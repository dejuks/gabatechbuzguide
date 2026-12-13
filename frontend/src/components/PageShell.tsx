import { notFound } from "next/navigation";
import type { ReactNode } from "react";
import { isLocale } from "@/lib/i18n";
import SiteHeader from "./SiteHeader";

export default function PageShell({ lang, narrow, children }: { lang: string; narrow?: boolean; children: ReactNode }) {
  if (!isLocale(lang)) notFound();

  return (
    <>
      <SiteHeader lang={lang} />
      <main className={`container page ${narrow ? "page-narrow" : ""}`}>{children}</main>
    </>
  );
}
