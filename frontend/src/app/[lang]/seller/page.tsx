import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ActionForm from "@/components/ActionForm";
import PageShell from "@/components/PageShell";
import ProductForm from "@/components/ProductForm";
import ShopForm from "@/components/ShopForm";
import { logout, submitProduct } from "@/lib/actions";
import { publicList, type Category, type Page, type SellerProduct, type Shop } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { isLocale } from "@/lib/i18n";
import { authedGet } from "@/lib/session";

export const metadata: Metadata = { robots: { index: false } };

type Props = { params: Promise<{ lang: string }>; searchParams: Promise<{ page?: string }> };

export default async function Seller({ params, searchParams }: Props) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();
  const t = getDictionary(lang);

  const shop = (await authedGet<{ shop: Shop }>("/shop", lang))?.shop ?? null;
  const approved = shop?.status === "approved";
  const page = Number((await searchParams).page) || 1;

  const [products, categories] = approved
    ? await Promise.all([
        authedGet<Page<SellerProduct>>(`/seller/products?page=${page}`, lang),
        publicList<{ data: Category[] }>("/categories", lang),
      ])
    : [null, null];

  const notice = shop && { pending: t.shopPending, rejected: t.shopRejected, suspended: t.shopSuspended, approved: null }[shop.status];

  return (
    <PageShell lang={lang}>
      <div className="section-heading">
        <h1>{shop?.name ?? t.openShop}</h1>
        <form action={logout}>
          <input type="hidden" name="lang" value={lang} />
          <button type="submit" className="link-button">{t.logout}</button>
        </form>
      </div>

      {notice && (
        <p className="notice">
          {notice}
          {shop.rejection_reason && <> {t.reason}: {shop.rejection_reason}</>}
        </p>
      )}

      {products && (
        <>
          <h2>{t.myProducts}</h2>
          {products.data.length === 0 && <p>{t.noProducts}</p>}
          <ul className="rows">
            {products.data.map((product) => (
              <li key={product.id}>
                <div>
                  <strong>{product.title?.[lang] || product.title?.en}</strong>
                  <span className={`status status-${product.status}`}>{t[`status_${product.status}`]}</span>
                  {product.rejection_reason && <small>{t.reason}: {product.rejection_reason}</small>}
                </div>
                {product.status !== "pending" && (
                  <Link href={`/${lang}/seller/products/${product.id}`} className="text-link">{t.edit}</Link>
                )}
                {(product.status === "draft" || product.status === "rejected") && (
                  <ActionForm action={submitProduct} submitLabel={t.submitReview} className="inline-form">
                    <input type="hidden" name="lang" value={lang} />
                    <input type="hidden" name="id" value={product.id} />
                  </ActionForm>
                )}
              </li>
            ))}
          </ul>
          {products.meta.last_page > 1 && (
            <div className="pager">
              {page > 1 && <Link href={`?page=${page - 1}`}>{t.previous}</Link>}
              <span>{page} / {products.meta.last_page}</span>
              {page < products.meta.last_page && <Link href={`?page=${page + 1}`}>{t.next}</Link>}
            </div>
          )}
          <details className="panel">
            <summary>{t.addProduct}</summary>
            <ProductForm lang={lang} categories={categories?.data ?? []} />
          </details>
        </>
      )}

      {shop?.status !== "suspended" && (
        approved ? (
          <details className="panel">
            <summary>{t.about}</summary>
            <ShopForm lang={lang} shop={shop} />
          </details>
        ) : <ShopForm lang={lang} shop={shop} />
      )}
    </PageShell>
  );
}
