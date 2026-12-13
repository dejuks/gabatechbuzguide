"use client";

import { useState, useTransition } from "react";
import { summarize } from "@/lib/reading";

type Labels = { title: string; button: string; loading: string; note: string; error: string };

export default function AiSummary({ slug, lang, labels }: { slug: string; lang: string; labels: Labels }) {
  const [summary, setSummary] = useState<string | null>(null);
  const [failed, setFailed] = useState(false);
  const [pending, start] = useTransition();

  const run = () =>
    start(async () => {
      setFailed(false);
      const result = await summarize(slug, lang);
      setSummary(result);
      setFailed(result === null);
    });

  const points = (summary ?? "")
    .split("\n")
    .map((line) => line.replace(/^\s*[-*•]\s*/, "").replaceAll("**", "").trim())
    .filter(Boolean);

  return (
    <aside className="ai-box" aria-live="polite">
      <h2>✦ {labels.title}</h2>
      {points.length > 0 ? (
        <>
          <ul>{points.map((point, i) => <li key={i}>{point}</li>)}</ul>
          <p className="ai-note">{labels.note}</p>
        </>
      ) : (
        <button type="button" className="ai-button" onClick={run} disabled={pending}>
          {pending ? labels.loading : labels.button}
        </button>
      )}
      {failed && <p className="ai-note">{labels.error}</p>}
    </aside>
  );
}
