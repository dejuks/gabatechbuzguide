import type { MetadataRoute } from "next";
import { publicList, publicGet, type Article, type Page, type Product } from "@/lib/api";
import { articlePath, staticPages } from "@/lib/sections";
import { SITE_URL } from "@/lib/config";
import { locales } from "@/lib/i18n";

export const revalidate = 3600;

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const paths = ["", "/products", "/news", "/tutorials", "/guides"];

  for (let page = 1, last = 1; page <= last && page <= 250; page++) {
    const result = await publicList<Page<Article>>(`/articles?page=${page}`, "en");
    if (!result) break;
    paths.push(...result.data.map(articlePath));
    last = result.meta.last_page;
  }

  for (const slug of staticPages) {
    // Only published pages are listed.
    if (await publicGet(`/pages/${slug}`, "en").catch(() => null)) paths.push(`/${slug}`);
  }

  for (let page = 1, last = 1; page <= last && page <= 250; page++) {
    const result = await publicList<Page<Product>>(`/products?page=${page}`, "en");
    if (!result) break;
    paths.push(...result.data.map((product) => `/products/${product.slug}`));
    last = result.meta.last_page;
  }

  return paths.map((path) => ({
    url: `${SITE_URL}/en${path}`,
    alternates: { languages: Object.fromEntries(locales.map((l) => [l, `${SITE_URL}/${l}${path}`])) },
  }));
}
