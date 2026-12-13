import Link from "next/link";
import { getDictionary } from "@/lib/dictionaries";
import type { Locale } from "@/lib/i18n";
import LanguageSwitcher from "./LanguageSwitcher";

export function Brand({ lang, className = "" }: { lang: Locale; className?: string }) {
  return (
    <Link href={`/${lang}`} className={`brand ${className}`} dir="ltr">
      <span className="brand-mark">T</span>
      <span>TechBiz<span className="brand-accent">Guide</span></span>
    </Link>
  );
}

export default function SiteHeader({ lang }: { lang: Locale }) {
  const t = getDictionary(lang);

  return (
    <header className="site-header">
      <div className="container nav-container">
        <Brand lang={lang} />
        <nav className="main-nav">
          <Link href={`/${lang}`}>{t.home}</Link>
          <Link href={`/${lang}/news`}>{t.news}</Link>
          <Link href={`/${lang}/tutorials`}>{t.tutorials}</Link>
          <Link href={`/${lang}/guides`}>{t.guides}</Link>
          <Link href={`/${lang}/products`}>{t.store}</Link>
          <Link href={`/${lang}/seller`}>{t.sell}</Link>
          <Link href={`/${lang}/login`}>{t.login}</Link>
        </nav>
        <div className="header-actions">
          <LanguageSwitcher lang={lang} />
          <Link href={`/${lang}/products`} className="nav-button">{t.store}</Link>
        </div>
      </div>
    </header>
  );
}
