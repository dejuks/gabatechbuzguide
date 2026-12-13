"use client";

import { useEffect } from "react";
import { recordView } from "@/lib/reading";

export default function ViewCounter({ slug }: { slug: string }) {
  useEffect(() => {
    void recordView(slug);
  }, [slug]);

  return null;
}
