"use server";

import { headers } from "next/headers";
import { API_URL } from "./config";
import { isLocale } from "./i18n";

/** Calls Laravel for a reader and passes on their address, so limits apply per visitor. */
async function post(path: string) {
  const forwarded = (await headers()).get("x-forwarded-for");

  return fetch(`${API_URL}${path}`, {
    method: "POST",
    headers: { Accept: "application/json", ...(forwarded && { "X-Forwarded-For": forwarded }) },
    cache: "no-store",
  });
}

export async function recordView(slug: string) {
  try {
    await post(`/articles/${encodeURIComponent(slug)}/view`);
  } catch {
    // Counting must never break the page.
  }
}

export async function summarize(slug: string, lang: string): Promise<string | null> {
  if (!isLocale(lang)) return null;

  try {
    const response = await post(`/articles/${encodeURIComponent(slug)}/summary?lang=${lang}`);
    if (!response.ok) return null;
    return (await response.json()).data.summary;
  } catch {
    return null;
  }
}
