import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import PageShell from "@/components/PageShell";
import { Price } from "@/components/ProductCard";
import { publicGet, type Product } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, isLocale } from "@/lib/i18n";

type Props = { params: Promise<{ lang: string; slug: string }> };

async function load(params: Props["params"]) {
  const { lang, slug } = await params;
  if (!isLocale(lang)) notFound();
  const result = await publicGet<{ data: Product }>(`/products/${encodeURIComponent(slug)}`, lang);
  if (!result) notFound();

  return { lang, product: result.data };
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang, product } = await load(params);
  const description = product.summary ?? product.description.slice(0, 160);

  return {
    title: product.title,
    description,
    alternates: alternates(lang, `/products/${product.slug}`),
    openGraph: { title: product.title, description, images: product.thumbnail_url ? [product.thumbnail_url] : [] },
  };
}

export default async function ProductPage({ params }: Props) {
  const { lang, product } = await load(params);
  const t = getDictionary(lang);
  const jsonLd = {
    "@context": "https://schema.org",
    "@type": "Product",
    name: product.title,
    description: product.summary ?? product.description,
    image: product.thumbnail_url ?? undefined,
    offers: { "@type": "Offer", price: product.sale_price ?? product.price, priceCurrency: product.currency },
  };

  return (
    <PageShell lang={lang}>
      {/* "<" is escaped so seller text cannot close the script tag. */}
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd).replace(/</g, "\\u003c") }} />
      <div className="product-layout">
        <div>
          {product.thumbnail_url && (
            /* eslint-disable-next-line @next/next/no-img-element */
            <img className="product-image" src={product.thumbnail_url} alt={product.title} />
          )}
          <h1>{product.title}</h1>
          <h2 className="subheading">{t.description}</h2>
          <p className="prewrap">{product.description}</p>
        </div>
        <aside className="panel">
          <Price product={product} />
          <p>{t.buySoon}</p>
          <p>{t.category}: <Link href={`/${lang}/products?category=${product.category.slug}`}>{product.category.name}</Link></p>
          <p>{t.soldBy}: <Link href={`/${lang}/shops/${product.shop.slug}`}>{product.shop.name}</Link></p>
        </aside>
      </div>
    </PageShell>
  );
}
