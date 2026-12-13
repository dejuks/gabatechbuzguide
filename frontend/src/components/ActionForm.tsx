"use client";

import { startTransition, useActionState, type ReactNode } from "react";
import type { FormState } from "@/lib/actions";

type Props = {
  action: (state: FormState, form: FormData) => Promise<FormState>;
  submitLabel: string;
  savedLabel?: string;
  className?: string;
  children: ReactNode;
};

/** Submits with onSubmit so that typed values stay in place when there is an error. */
export default function ActionForm({ action, submitLabel, savedLabel, className = "form", children }: Props) {
  const [state, dispatch, pending] = useActionState(action, {});

  return (
    <form
      className={className}
      action={dispatch}
      onSubmit={(event) => {
        event.preventDefault();
        const data = new FormData(event.currentTarget);
        startTransition(() => dispatch(data));
      }}
    >
      {children}
      {state.errors && (
        <ul className="form-errors" role="alert">
          {state.errors.map((error) => <li key={error}>{error}</li>)}
        </ul>
      )}
      {state.ok && savedLabel && <p className="form-success" role="status">{savedLabel}</p>}
      <button type="submit" className="button-primary" disabled={pending}>
        {pending ? "…" : submitLabel}
      </button>
    </form>
  );
}
