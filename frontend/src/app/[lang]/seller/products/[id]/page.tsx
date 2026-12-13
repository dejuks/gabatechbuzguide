import type { Metadata } from "next";
import { notFound, redirect } from "next/navigation";
import PageShell from "@/components/PageShell";
import ProductForm from "@/components/ProductForm";
import { publicList, type Category, type SellerProduct } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { isLocale } from "@/lib/i18n";
import { authedGet } from "@/lib/session";

export const metadata: Metadata = { robots: { index: false } };

export default async function EditProduct({ params }: { params: Promise<{ lang: string; id: string }> }) {
  const { lang, id } = await params;
  if (!isLocale(lang) || !/^\d+$/.test(id)) notFound();

  const result = await authedGet<{ data: SellerProduct }>(`/seller/products/${id}`, lang);
  if (!result) notFound();
  if (result.data.status === "pending") redirect(`/${lang}/seller`);

  const categories = await publicList<{ data: Category[] }>("/categories", lang);

  return (
    <PageShell lang={lang} narrow>
      <h1>{getDictionary(lang).editProduct}</h1>
      <ProductForm lang={lang} categories={categories?.data ?? []} product={result.data} />
    </PageShell>
  );
}
