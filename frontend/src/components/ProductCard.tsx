import Link from "next/link";
import { formatPrice, type Product } from "@/lib/api";
import type { Locale } from "@/lib/i18n";

export function Price({ product }: { product: Product }) {
  return (
    <span className="price" dir="ltr">
      {formatPrice(product.sale_price ?? product.price, product.currency)}
      {product.sale_price && <s>{formatPrice(product.price, product.currency)}</s>}
    </span>
  );
}

export default function ProductCard({ product, lang }: { product: Product; lang: Locale }) {
  return (
    <Link href={`/${lang}/products/${product.slug}`} className="article-card">
      <div className="article-art article-blue">
        {product.thumbnail_url
          ? /* eslint-disable-next-line @next/next/no-img-element */
            <img className="cover" src={product.thumbnail_url} alt={product.title} loading="lazy" />
          : <span className="art-symbol">▥</span>}
      </div>
      <div className="article-content">
        <span className="article-category">{product.category.name}</span>
        <h3>{product.title}</h3>
        <p>{product.summary}</p>
        <div className="article-meta">
          <Price product={product} />
          <span>{product.shop.name}</span>
        </div>
      </div>
    </Link>
  );
}
