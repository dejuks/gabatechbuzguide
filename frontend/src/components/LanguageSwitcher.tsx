"use client";

import { usePathname, useRouter } from "next/navigation";
import { localeNames, locales, type Locale } from "@/lib/i18n";

export default function LanguageSwitcher({ lang }: { lang: Locale }) {
  const pathname = usePathname();
  const router = useRouter();

  return (
    <select
      className="language-select"
      aria-label="Language"
      value={lang}
      onChange={(event) => router.push(pathname.replace(`/${lang}`, `/${event.target.value}`))}
    >
      {locales.map((code) => <option key={code} value={code}>{localeNames[code]}</option>)}
    </select>
  );
}
