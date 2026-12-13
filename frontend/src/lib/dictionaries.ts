import am from "@/dictionaries/am.json";
import ar from "@/dictionaries/ar.json";
import en from "@/dictionaries/en.json";
import om from "@/dictionaries/om.json";
import zh from "@/dictionaries/zh.json";
import type { Locale } from "./i18n";

export type Dictionary = typeof en;

const dictionaries: Record<Locale, Dictionary> = { en, om, am, ar, zh };

export const getDictionary = (locale: Locale) => dictionaries[locale];
