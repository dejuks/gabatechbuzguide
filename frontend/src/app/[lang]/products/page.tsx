import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import PageShell from "@/components/PageShell";
import ProductCard from "@/components/ProductCard";
import { publicList, type Category, type Page, type Product } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, isLocale } from "@/lib/i18n";

type Props = {
  params: Promise<{ lang: string }>;
  searchParams: Promise<{ q?: string; category?: string; page?: string }>;
};

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang } = await params;
  return isLocale(lang) ? { title: getDictionary(lang).store, alternates: alternates(lang, "/products") } : {};
}

export default async function Products({ params, searchParams }: Props) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const t = getDictionary(lang);
  const { q, category, page } = await searchParams;

  const query = (extra: Record<string, string | undefined>) =>
    new URLSearchParams(
      Object.entries({ q, category, ...extra }).filter((entry): entry is [string, string] => Boolean(entry[1])),
    ).toString();

  const [products, categories] = await Promise.all([
    publicList<Page<Product>>(`/products?${query({ page })}`, lang),
    publicList<{ data: Category[] }>("/categories", lang),
  ]);
  const meta = products?.meta;

  return (
    <PageShell lang={lang}>
      <h1>{t.store}</h1>
      <form className="search-form wide" method="GET">
        {category && <input type="hidden" name="category" value={category} />}
        <input type="search" name="q" defaultValue={q} placeholder={t.searchProducts} aria-label={t.searchProducts} />
        <button type="submit">{t.search}</button>
      </form>
      <nav className="chips">
        <Link href={`/${lang}/products`} className={category ? "" : "active"}>{t.all}</Link>
        {categories?.data.map((c) => (
          <Link key={c.slug} href={`/${lang}/products?category=${c.slug}`} className={category === c.slug ? "active" : ""}>
            {c.name}
          </Link>
        ))}
      </nav>

      {!products ? <p>{t.apiDown}</p> : products.data.length === 0 ? <p>{t.noProducts}</p> : (
        <div className="article-grid">
          {products.data.map((product) => <ProductCard key={product.slug} product={product} lang={lang} />)}
        </div>
      )}

      {meta && meta.last_page > 1 && (
        <div className="pager">
          {meta.current_page > 1 && <Link href={`?${query({ page: String(meta.current_page - 1) })}`}>{t.previous}</Link>}
          <span>{meta.current_page} / {meta.last_page}</span>
          {meta.current_page < meta.last_page && <Link href={`?${query({ page: String(meta.current_page + 1) })}`}>{t.next}</Link>}
        </div>
      )}
    </PageShell>
  );
}
