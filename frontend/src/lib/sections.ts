import type { Article } from "./api";

/** URL section -> article type. */
export const sections = { news: "news", tutorials: "tutorial", guides: "guide" } as const;
export type Section = keyof typeof sections;

export const staticPages = ["about", "contact", "privacy-policy", "editorial-policy"];

export const isSection = (value: string): value is Section => Object.hasOwn(sections, value);

export function articlePath(article: Pick<Article, "type" | "slug">) {
  const section = (Object.keys(sections) as Section[]).find((key) => sections[key] === article.type);
  return `/${section}/${article.slug}`;
}
