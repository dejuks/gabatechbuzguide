export const locales = ["en", "om", "am", "ar", "zh"] as const;
export type Locale = (typeof locales)[number];
export const defaultLocale: Locale = "en";

export const localeNames: Record<Locale, string> = {
  en: "English",
  om: "Afaan Oromoo",
  am: "አማርኛ",
  ar: "العربية",
  zh: "中文",
};

export const isLocale = (value: string): value is Locale => (locales as readonly string[]).includes(value);
export const direction = (locale: Locale) => (locale === "ar" ? "rtl" : "ltr");

export function alternates(lang: Locale, path = "") {
  return {
    canonical: `/${lang}${path}`,
    languages: Object.fromEntries(locales.map((l) => [l, `/${l}${path}`])),
  };
}
