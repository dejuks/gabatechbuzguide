import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ActionForm from "@/components/ActionForm";
import PageShell from "@/components/PageShell";
import { login } from "@/lib/actions";
import { getDictionary } from "@/lib/dictionaries";
import { isLocale } from "@/lib/i18n";

export const metadata: Metadata = { robots: { index: false } };

export default async function Login({ params }: { params: Promise<{ lang: string }> }) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const t = getDictionary(lang);

  return (
    <PageShell lang={lang} narrow>
      <h1>{t.login}</h1>
      <ActionForm action={login} submitLabel={t.login}>
        <input type="hidden" name="lang" value={lang} />
        <label>{t.email}<input type="email" name="email" autoComplete="email" required /></label>
        <label>{t.password}<input type="password" name="password" autoComplete="current-password" required /></label>
      </ActionForm>
      <p><Link href={`/${lang}/register`} className="text-link">{t.register}</Link></p>
    </PageShell>
  );
}
