"use server";

import { revalidatePath } from "next/cache";
import { headers } from "next/headers";
import { redirect } from "next/navigation";
import { getDictionary } from "./dictionaries";
import { defaultLocale, isLocale } from "./i18n";
import { apiFetch, clearToken, setToken } from "./session";

export type FormState = { ok?: boolean; errors?: string[] };

const langOf = (form: FormData) => {
  const value = String(form.get("lang"));
  return isLocale(value) ? value : defaultLocale;
};

/** Sends a form to Laravel and turns its error replies into a list of messages. */
async function send(path: string, form: FormData, init: RequestInit) {
  try {
    const response = await apiFetch(path, init);
    const body = await response.json().catch(() => ({}));
    if (response.ok) return { body };

    const errors: string[] = body.errors
      ? (Object.values(body.errors).flat() as string[])
      : [body.message ?? getDictionary(langOf(form)).apiDown];
    return { errors };
  } catch {
    return { errors: [getDictionary(langOf(form)).apiDown] };
  }
}

/** Drops Next.js internal fields, the page language and empty values. */
function clean(form: FormData) {
  const data = new FormData();
  for (const [key, value] of form.entries()) {
    if (key.startsWith("$ACTION") || key === "lang" || key === "id") continue;
    if (typeof value === "string" ? value === "" : value.size === 0) continue;
    data.append(key, value);
  }
  return data;
}

/** Turns fields named like title[en] into { title: { en } }. */
function toJson(form: FormData) {
  const result: Record<string, unknown> = {};
  for (const [key, value] of clean(form).entries()) {
    const match = key.match(/^(\w+)\[(\w+)\]$/);
    if (match) {
      result[match[1]] = { ...(result[match[1]] as object), [match[2]]: value };
    } else {
      result[key] = value;
    }
  }
  return JSON.stringify(result);
}

async function authenticate(path: "login" | "register", form: FormData): Promise<FormState> {
  // Laravel limits sign-in attempts per visitor, so pass the visitor's address on.
  const forwarded = (await headers()).get("x-forwarded-for");
  const { body, errors } = await send(`/auth/${path}`, form, {
    method: "POST",
    headers: { "Content-Type": "application/json", ...(forwarded && { "X-Forwarded-For": forwarded }) },
    body: toJson(form),
  });
  if (errors) return { errors };

  await setToken(body.token);
  redirect(`/${langOf(form)}/seller`);
}

export async function login(_: FormState, form: FormData) {
  return authenticate("login", form);
}

export async function register(_: FormState, form: FormData) {
  return authenticate("register", form);
}

export async function logout(form: FormData) {
  await apiFetch("/auth/logout", { method: "POST" }).catch(() => undefined);
  await clearToken();
  redirect(`/${langOf(form)}`);
}

export async function saveShop(_: FormState, form: FormData): Promise<FormState> {
  const exists = form.get("id") === "existing";
  const { errors } = await send("/shop", form, {
    method: exists ? "PATCH" : "POST",
    headers: { "Content-Type": "application/json" },
    body: toJson(form),
  });
  if (errors) return { errors };

  revalidatePath(`/${langOf(form)}/seller`);
  return { ok: true };
}

export async function saveProduct(_: FormState, form: FormData): Promise<FormState> {
  const id = Number(form.get("id"));
  const { errors } = await send(id ? `/seller/products/${id}` : "/seller/products", form, {
    method: "POST",
    body: clean(form),
  });
  if (errors) return { errors };

  redirect(`/${langOf(form)}/seller`);
}

export async function submitProduct(_: FormState, form: FormData): Promise<FormState> {
  const { errors } = await send(`/seller/products/${Number(form.get("id"))}/submit`, form, { method: "POST" });
  if (errors) return { errors };

  revalidatePath(`/${langOf(form)}/seller`);
  return { ok: true };
}
