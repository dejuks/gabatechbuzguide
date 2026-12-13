import type { Metadata } from "next";
import { notFound } from "next/navigation";
import PageShell from "@/components/PageShell";
import ProductCard from "@/components/ProductCard";
import { publicGet, publicList, type Page, type Product } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, isLocale } from "@/lib/i18n";

type Props = { params: Promise<{ lang: string; slug: string }> };

async function load(params: Props["params"]) {
  const { lang, slug } = await params;
  if (!isLocale(lang)) notFound();
  const result = await publicGet<{ shop: { slug: string; name: string; description: string | null } }>(
    `/shops/${encodeURIComponent(slug)}`, lang,
  );
  if (!result) notFound();

  return { lang, shop: result.shop };
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang, shop } = await load(params);
  return { title: shop.name, description: shop.description ?? undefined, alternates: alternates(lang, `/shops/${shop.slug}`) };
}

export default async function ShopPage({ params }: Props) {
  const { lang, shop } = await load(params);
  const products = await publicList<Page<Product>>(`/products?shop=${shop.slug}`, lang);

  return (
    <PageShell lang={lang}>
      <h1>{shop.name}</h1>
      <p className="prewrap">{shop.description}</p>
      {products?.data.length ? (
        <div className="article-grid">
          {products.data.map((product) => <ProductCard key={product.slug} product={product} lang={lang} />)}
        </div>
      ) : <p>{getDictionary(lang).noProducts}</p>}
    </PageShell>
  );
}
