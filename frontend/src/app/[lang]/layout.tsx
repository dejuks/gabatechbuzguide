import type { Metadata, Viewport } from "next";
import { notFound } from "next/navigation";
import { SITE_NAME, SITE_URL } from "@/lib/config";
import { direction, isLocale, locales } from "@/lib/i18n";
import "../globals.css";

export const metadata: Metadata = {
  title: {
    default: `${SITE_NAME} | Technology, Business & Finance`,
    template: `%s | ${SITE_NAME}`,
  },
  description:
    "Explore practical technology tutorials, business management guides, accounting and finance resources, AI productivity tips and free developer scripts.",
  applicationName: SITE_NAME,
  metadataBase: new URL(SITE_URL),
  openGraph: { siteName: SITE_NAME, images: ["/brand/og.png"] },
};

export const viewport: Viewport = { themeColor: "#0066e0" };

export const generateStaticParams = () => locales.map((lang) => ({ lang }));

export default async function RootLayout({
  children,
  params,
}: Readonly<{ children: React.ReactNode; params: Promise<{ lang: string }> }>) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();

  return (
    <html lang={lang} dir={direction(lang)}>
      <body>{children}</body>
    </html>
  );
}
