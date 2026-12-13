import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ArticleCard from "@/components/ArticleCard";
import PageShell from "@/components/PageShell";
import { publicGet, publicList, type Article, type Category, type Page } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, isLocale } from "@/lib/i18n";
import { isSection, sections, staticPages } from "@/lib/sections";

// Serves both the article lists (news, tutorials, guides) and the footer pages.
type Props = {
  params: Promise<{ lang: string; section: string }>;
  searchParams: Promise<{ q?: string; category?: string; page?: string }>;
};

const loadPage = async (slug: string, lang: Parameters<typeof publicGet>[1]) =>
  (await publicGet<{ data: Article }>(`/pages/${slug}`, lang))?.data;

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang, section } = await params;
  if (!isLocale(lang)) return {};
  const alternatesFor = alternates(lang, `/${section}`);

  if (isSection(section)) return { title: getDictionary(lang)[section], alternates: alternatesFor };
  if (!staticPages.includes(section)) return {};

  const page = await loadPage(section, lang);
  return page ? { title: page.title, alternates: alternatesFor } : {};
}

export default async function SectionPage({ params, searchParams }: Props) {
  const { lang, section } = await params;
  if (!isLocale(lang)) notFound();

  if (staticPages.includes(section)) {
    const page = await loadPage(section, lang);
    if (!page) notFound();

    return (
      <PageShell lang={lang} narrow>
        <h1>{page.title}</h1>
        {/* HTML is produced by the API with raw HTML and unsafe links removed. */}
        <div className="prose" dangerouslySetInnerHTML={{ __html: page.html ?? "" }} />
      </PageShell>
    );
  }

  if (!isSection(section)) notFound();
  const t = getDictionary(lang);
  const { q, category, page } = await searchParams;

  const query = (extra: Record<string, string | undefined>) =>
    new URLSearchParams(
      Object.entries({ q, category, ...extra }).filter((entry): entry is [string, string] => Boolean(entry[1])),
    ).toString();

  const [articles, categories] = await Promise.all([
    publicList<Page<Article>>(`/articles?type=${sections[section]}&${query({ page })}`, lang),
    publicList<{ data: Category[] }>("/categories?type=article", lang),
  ]);
  const meta = articles?.meta;

  return (
    <PageShell lang={lang}>
      <h1>{t[section]}</h1>
      <form className="search-form wide" method="GET">
        {category && <input type="hidden" name="category" value={category} />}
        <input type="search" name="q" defaultValue={q} placeholder={t.searchArticles} aria-label={t.searchArticles} />
        <button type="submit">{t.search}</button>
      </form>
      <nav className="chips">
        <Link href={`/${lang}/${section}`} className={category ? "" : "active"}>{t.all}</Link>
        {categories?.data.map((c) => (
          <Link key={c.slug} href={`/${lang}/${section}?category=${c.slug}`} className={category === c.slug ? "active" : ""}>
            {c.name}
          </Link>
        ))}
      </nav>

      {!articles ? <p>{t.apiDown}</p> : articles.data.length === 0 ? <p>{t.noArticles}</p> : (
        <div className="article-grid">
          {articles.data.map((article) => <ArticleCard key={article.slug} article={article} lang={lang} />)}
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
