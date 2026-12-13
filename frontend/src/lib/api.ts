import { API_URL } from "./config";
import type { Locale } from "./i18n";

export type Translations = Partial<Record<Locale, string | null>> | null;

export type Category = { id: number; slug: string; name: string };

export type Product = {
  slug: string;
  title: string;
  summary: string | null;
  description: string;
  price: string;
  sale_price: string | null;
  currency: string;
  thumbnail_url: string | null;
  category: { slug: string; name: string };
  shop: { slug: string; name: string };
  published_at: string | null;
};

export type Article = {
  slug: string;
  type: "news" | "tutorial" | "guide" | "page";
  title: string;
  excerpt: string | null;
  html?: string;
  ai_summary?: boolean;
  cover_url: string | null;
  category: { slug: string; name: string } | null;
  author: string | null;
  series: string | null;
  published_at: string | null;
  updated_at: string | null;
};

export type Page<T> = { data: T[]; meta: { current_page: number; last_page: number } };

export type Shop = {
  slug: string;
  name: string;
  phone: string;
  status: "pending" | "approved" | "rejected" | "suspended";
  rejection_reason: string | null;
  description: Translations;
  bank_code: string | null;
  account_name: string | null;
};

export type SellerProduct = {
  id: number;
  category_id: number;
  title: Translations;
  summary: Translations;
  description: Translations;
  price: string;
  sale_price: string | null;
  thumbnail_url: string | null;
  has_file: boolean;
  status: "draft" | "pending" | "approved" | "rejected";
  rejection_reason: string | null;
};

/** Public data, cached for a minute to spare the database. Returns null on 404. */
export async function publicGet<T>(path: string, lang: Locale): Promise<T | null> {
  const url = `${API_URL}${path}${path.includes("?") ? "&" : "?"}lang=${lang}`;
  const response = await fetch(url, { headers: { Accept: "application/json" }, next: { revalidate: 60 } });

  if (response.status === 404) return null;
  if (!response.ok) throw new Error(`API ${response.status} for ${path}`);

  return response.json() as Promise<T>;
}

/** For lists that may be empty: a build or a page still works if the API is down. */
export async function publicList<T>(path: string, lang: Locale): Promise<T | null> {
  try {
    return await publicGet<T>(path, lang);
  } catch {
    console.warn(`API not reachable for ${path}. Is Laravel running at ${API_URL}?`);
    return null;
  }
}

export const formatPrice = (amount: string, currency: string) =>
  `${Number(amount).toLocaleString("en-US", { minimumFractionDigits: 2 })} ${currency}`;
