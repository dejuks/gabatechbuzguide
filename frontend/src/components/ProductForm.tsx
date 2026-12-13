import ActionForm from "@/components/ActionForm";
import { saveProduct } from "@/lib/actions";
import type { Category, SellerProduct } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { direction, localeNames, locales, type Locale } from "@/lib/i18n";

type Props = { lang: Locale; categories: Category[]; product?: SellerProduct };

export default function ProductForm({ lang, categories, product }: Props) {
  const t = getDictionary(lang);

  const texts = (code: Locale) => {
    const required = code === "en";
    return (
      <fieldset key={code} dir={direction(code)}>
        <legend>{localeNames[code]}</legend>
        <label>{t.title}<input name={`title[${code}]`} defaultValue={product?.title?.[code] ?? ""} maxLength={160} required={required} /></label>
        <label>{t.summary}<input name={`summary[${code}]`} defaultValue={product?.summary?.[code] ?? ""} maxLength={300} /></label>
        <label>{t.description}<textarea name={`description[${code}]`} rows={6} maxLength={20000} required={required} defaultValue={product?.description?.[code] ?? ""} /></label>
      </fieldset>
    );
  };

  return (
    <ActionForm action={saveProduct} submitLabel={t.save}>
      <input type="hidden" name="lang" value={lang} />
      <input type="hidden" name="id" value={product?.id ?? ""} />
      {product?.status === "approved" && <p className="notice">{t.liveWarning}</p>}
      <label>{t.category}
        <select name="category_id" defaultValue={product?.category_id} required>
          {categories.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
        </select>
      </label>
      {texts("en")}
      <details>
        <summary>{t.otherLanguages}</summary>
        {locales.filter((code) => code !== "en").map(texts)}
      </details>
      <label>{t.price}<input type="number" name="price" min="0" step="0.01" defaultValue={product?.price} required /></label>
      <label>{t.salePrice}<input type="number" name="sale_price" min="0" step="0.01" defaultValue={product?.sale_price ?? ""} /></label>
      <label>{t.thumbnail}<input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp" /></label>
      <label>{t.productFile}<input type="file" name="file" accept=".zip,.pdf,.docx,.xlsx,.pptx" /></label>
      {product?.has_file && <small>{t.keepFile}</small>}
    </ActionForm>
  );
}
