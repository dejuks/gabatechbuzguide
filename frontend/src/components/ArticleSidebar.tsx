import Link from "next/link";
import { publicList, type Article, type Page } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import type { Locale } from "@/lib/i18n";
import { articlePath } from "@/lib/sections";

export default async function ArticleSidebar({ lang, current }: { lang: Locale; current: string }) {
  const t = getDictionary(lang);
  const [latest, popular] = await Promise.all([
    publicList<Page<Article>>("/articles?limit=6", lang),
    publicList<Page<Article>>("/articles?sort=popular&limit=6", lang),
  ]);
  const lists = [
    { title: t.latestArticles, items: latest?.data },
    { title: t.mostViewed, items: popular?.data },
  ];

  return (
    <aside className="article-side">
      {lists.map(({ title, items }) => {
        const others = (items ?? []).filter((item) => item.slug !== current).slice(0, 5);
        if (others.length === 0) return null;

        return (
          <section key={title}>
            <h2>{title}</h2>
            <ul>
              {others.map((item) => (
                <li key={item.slug}>
                  <Link href={`/${lang}${articlePath(item)}`}>{item.title}</Link>
                  <small>{item.published_at?.slice(0, 10)}</small>
                </li>
              ))}
            </ul>
          </section>
        );
      })}
    </aside>
  );
}
