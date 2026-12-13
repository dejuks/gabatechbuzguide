import ActionForm from "@/components/ActionForm";
import { saveShop } from "@/lib/actions";
import type { Shop } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { direction, localeNames, locales, type Locale } from "@/lib/i18n";

export default function ShopForm({ lang, shop }: { lang: Locale; shop: Shop | null }) {
  const t = getDictionary(lang);

  return (
    <ActionForm action={saveShop} submitLabel={shop ? t.save : t.openShop} savedLabel={t.saved}>
      <input type="hidden" name="lang" value={lang} />
      <input type="hidden" name="id" value={shop ? "existing" : ""} />
      <label>{t.shopName}<input name="name" defaultValue={shop?.name} maxLength={120} required /></label>
      <label>{t.phone}<input type="tel" name="phone" defaultValue={shop?.phone} maxLength={30} required /></label>
      {locales.map((code) => (
        <label key={code}>{t.about} ({localeNames[code]})
          <textarea name={`description[${code}]`} dir={direction(code)} rows={3} maxLength={2000} defaultValue={shop?.description?.[code] ?? ""} />
        </label>
      ))}
      <fieldset>
        <legend>{t.payout}</legend>
        <label>{t.bankCode}<input name="bank_code" defaultValue={shop?.bank_code ?? ""} maxLength={20} /></label>
        <label>{t.accountName}<input name="account_name" defaultValue={shop?.account_name ?? ""} maxLength={150} /></label>
        <label>{t.accountNumber}<input name="account_number" inputMode="numeric" maxLength={40} autoComplete="off" /></label>
        {shop && <small>{t.keepNumber}</small>}
      </fieldset>
    </ActionForm>
  );
}
