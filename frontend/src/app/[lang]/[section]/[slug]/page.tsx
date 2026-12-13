import type { Metadata } from "next";
import { notFound } from "next/navigation";
import PageShell from "@/components/PageShell";
import { publicGet, type Article } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, isLocale } from "@/lib/i18n";
import { isSection, sections } from "@/lib/sections";

type Props = { params: Promise<{ lang: string; section: string; slug: string }> };

async function load(params: Props["params"]) {
  const { lang, section, slug } = await params;
  if (!isLocale(lang) || !isSection(section)) notFound();

  const result = await publicGet<{ data: Article }>(`/articles/${encodeURIComponent(slug)}`, lang);
  if (!result || result.data.type !== sections[section]) notFound();

  return { lang, section, article: result.data };
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang, section, article } = await load(params);

  return {
    title: article.title,
    description: article.excerpt ?? undefined,
    alternates: alternates(lang, `/${section}/${article.slug}`),
    openGraph: {
      type: "article",
      title: article.title,
      description: article.excerpt ?? undefined,
      images: article.cover_url ? [article.cover_url] : [],
    },
  };
}

export default async function ArticlePage({ params }: Props) {
  const { lang, section, article } = await load(params);
  const t = getDictionary(lang);
  const jsonLd = {
    "@context": "https://schema.org",
    "@type": section === "news" ? "NewsArticle" : "Article",
    headline: article.title,
    image: article.cover_url ?? undefined,
    datePublished: article.published_at,
    dateModified: article.updated_at,
    author: article.author ? { "@type": "Person", name: article.author } : undefined,
  };

  return (
    <PageShell lang={lang} narrow>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd).replace(/</g, "\\u003c") }} />
      <article>
        {article.category && <span className="article-category">{article.category.name}</span>}
        <h1>{article.title}</h1>
        <p className="byline">
          {article.author && <>{t.by} {article.author} · </>}
          <time dateTime={article.published_at ?? undefined}>{article.published_at?.slice(0, 10)}</time>
          {article.series && <> · {article.series}</>}
        </p>
        {article.cover_url && (
          /* eslint-disable-next-line @next/next/no-img-element */
          <img className="product-image" src={article.cover_url} alt="" />
        )}
        <div className="prose" dangerouslySetInnerHTML={{ __html: article.html ?? "" }} />
      </article>
    </PageShell>
  );
}
