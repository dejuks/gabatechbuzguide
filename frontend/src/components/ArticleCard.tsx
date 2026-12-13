import Link from "next/link";
import type { Article } from "@/lib/api";
import type { Locale } from "@/lib/i18n";
import { articlePath } from "@/lib/sections";

export default function ArticleCard({ article, lang }: { article: Article; lang: Locale }) {
  return (
    <Link href={`/${lang}${articlePath(article)}`} className="article-card">
      <div className="article-art article-purple">
        {article.cover_url
          ? /* eslint-disable-next-line @next/next/no-img-element */
            <img className="cover" src={article.cover_url} alt="" loading="lazy" />
          : <span className="art-symbol">▤</span>}
      </div>
      <div className="article-content">
        <span className="article-category">{article.category?.name}</span>
        <h3>{article.title}</h3>
        <p>{article.excerpt}</p>
        <div className="article-meta">
          <span>{article.published_at?.slice(0, 10)}</span>
          <span>{article.author}</span>
        </div>
      </div>
    </Link>
  );
}
