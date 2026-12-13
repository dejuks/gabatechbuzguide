import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ActionForm from "@/components/ActionForm";
import PageShell from "@/components/PageShell";
import { register } from "@/lib/actions";
import { getDictionary } from "@/lib/dictionaries";
import { isLocale } from "@/lib/i18n";

export const metadata: Metadata = { robots: { index: false } };

export default async function Register({ params }: { params: Promise<{ lang: string }> }) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const t = getDictionary(lang);

  return (
    <PageShell lang={lang} narrow>
      <h1>{t.register}</h1>
      <ActionForm action={register} submitLabel={t.register}>
        <input type="hidden" name="lang" value={lang} />
        <label>{t.name}<input name="name" autoComplete="name" maxLength={120} required /></label>
        <label>{t.email}<input type="email" name="email" autoComplete="email" required /></label>
        <label>{t.password}<input type="password" name="password" autoComplete="new-password" minLength={8} required /></label>
        <label>{t.confirmPassword}<input type="password" name="password_confirmation" autoComplete="new-password" minLength={8} required /></label>
      </ActionForm>
      <p><Link href={`/${lang}/login`} className="text-link">{t.login}</Link></p>
    </PageShell>
  );
}
