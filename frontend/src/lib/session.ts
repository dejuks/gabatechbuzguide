import "server-only";
import { cookies } from "next/headers";
import { redirect } from "next/navigation";
import { API_URL } from "./config";
import type { Locale } from "./i18n";

const COOKIE = "gc_token";

export async function setToken(token: string) {
  (await cookies()).set(COOKIE, token, {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: 60 * 60 * 24 * 30,
  });
}

export async function getToken() {
  return (await cookies()).get(COOKIE)?.value;
}

export async function clearToken() {
  (await cookies()).delete(COOKIE);
}

/** A request on behalf of the signed-in user. The token never reaches browser scripts. */
export async function apiFetch(path: string, init: RequestInit = {}) {
  const token = await getToken();
  const headers = new Headers(init.headers);
  headers.set("Accept", "application/json");
  if (token) headers.set("Authorization", `Bearer ${token}`);

  return fetch(`${API_URL}${path}`, { ...init, headers, cache: "no-store" });
}

/** For pages that need a signed-in user. */
export async function authedGet<T>(path: string, lang: Locale): Promise<T | null> {
  if (!(await getToken())) redirect(`/${lang}/login`);

  const response = await apiFetch(path);
  if (response.status === 401 || response.status === 403) redirect(`/${lang}/login`);
  if (response.status === 404) return null;
  if (!response.ok) throw new Error(`API ${response.status} for ${path}`);

  return response.json() as Promise<T>;
}
