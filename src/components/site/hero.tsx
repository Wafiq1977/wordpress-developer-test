"use client";

import { useState } from "react";
import { ArrowRight, Loader2 } from "lucide-react";
import { useToast } from "@/hooks/use-toast";
import { SiteIcon } from "./icon-map";
import type { HeroContent } from "@/lib/site-content";

function colorClass(color: string) {
  switch (color) {
    case "green":
      return "text-agency-green text-glow";
    case "blue":
      return "text-agency-blue [text-shadow:0_0_22px_rgba(107,198,210,0.4)]";
    default:
      return "text-white";
  }
}

export function Hero({ content }: { content: HeroContent }) {
  const { toast } = useToast();
  const [submitting, setSubmitting] = useState(false);
  const [values, setValues] = useState<Record<string, string>>({});

  const setField = (name: string, value: string) =>
    setValues((v) => ({ ...v, [name]: value }));

  async function handleSubmit(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setSubmitting(true);
    try {
      const res = await fetch("/api/leads", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(values),
      });
      if (!res.ok) {
        const data = await res.json().catch(() => ({}));
        throw new Error(data.error || "Failed to submit");
      }
      toast({
        title: "Quote request sent!",
        description: "We'll get back to you within 24 hours with a fixed quote.",
      });
      setValues({});
      (e.target as HTMLFormElement).reset();
    } catch (err) {
      toast({
        title: "Something went wrong",
        description: err instanceof Error ? err.message : "Please try again.",
        variant: "destructive",
      });
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <section id="home" className="relative overflow-hidden pt-16">
      {/* Background layers — perspective horizon grid + glow + grid + scanlines, like the reference */}
      <div className="hero-glow pointer-events-none absolute inset-0" aria-hidden="true" />
      <div className="hero-burst pointer-events-none absolute inset-0" aria-hidden="true" />
      <div className="grid-pattern pointer-events-none absolute inset-0 opacity-70" aria-hidden="true" />
      <div className="scanlines pointer-events-none absolute inset-0" aria-hidden="true" />
      {/* Perspective digital-horizon floor at the bottom of the hero */}
      <div className="hero-horizon pointer-events-none absolute inset-x-0 bottom-0 h-[46%]" aria-hidden="true" />

      <div className="relative mx-auto grid max-w-[1210px] gap-8 px-4 pb-10 pt-6 sm:px-6 lg:grid-cols-[1.24fr_0.76fr] lg:gap-10 lg:px-8 lg:pb-12 lg:pt-10">
        {/* ===== Left column ===== */}
        <div className="flex flex-col justify-center">
          <p className="font-heading text-xs font-semibold tracking-wider text-agency-green">
            {content.eyebrow}
          </p>

          <h1 className="mt-3 font-heading text-[2rem] font-extrabold leading-[1.08] tracking-tight sm:text-[3.05rem] xl:text-[3.4rem]">
            {content.titleParts.map((part, i) => (
              <span key={i} className={colorClass(part.color)}>
                {part.text.split("\n").map((line, j, arr) => (
                  <span key={j}>
                    {line}
                    {j < arr.length - 1 && <br />}
                  </span>
                ))}
              </span>
            ))}
          </h1>

          <p className="mt-3.5 max-w-xl text-[15px] leading-relaxed text-agency-dim">
            {content.paragraph}
          </p>

          <ul className="mt-4 space-y-2.5 rounded-xl border border-agency-green/20 bg-agency-panel/60 p-3.5">
            {content.bullets.map((b, i) => (
              <li key={i} className="flex items-start gap-3">
                <span className="mt-0.5 flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full border border-agency-green/50 bg-agency-green/10 shadow-[0_0_10px_rgba(82,222,79,0.25)]">
                  <SiteIcon name={b.icon} className="h-3 w-3 text-agency-green" />
                </span>
                <span className="text-[13.5px] text-agency-text/90">{b.text}</span>
              </li>
            ))}
          </ul>

          <div className="mt-5 flex flex-col gap-3 sm:flex-row">
            <a
              href={content.primaryCta.href}
              className="inline-flex items-center justify-center gap-2 rounded-md bg-agency-green px-5 py-3 font-heading text-[13px] font-bold tracking-wide text-agency-bg transition-all hover:shadow-[0_0_30px_rgba(82,222,79,0.5)]"
            >
              {content.primaryCta.label}
              <ArrowRight className="h-4 w-4" aria-hidden="true" />
            </a>
            <a
              href={content.secondaryCta.href}
              className="inline-flex items-center justify-center rounded-md border border-agency-text/25 px-5 py-3 font-heading text-[13px] font-bold tracking-wide text-white transition-colors hover:border-agency-green/60 hover:text-agency-green"
            >
              {content.secondaryCta.label}
            </a>
          </div>
        </div>

        {/* ===== Right column: quote form ===== */}
        <div id="quote" className="flex items-center">
          <div
            className="glow-card w-full rounded-2xl border border-agency-green/55 bg-agency-panel/92 p-4 backdrop-blur-sm sm:p-5"
            role="form"
            aria-label="Quote request form"
          >
            <h2 className="font-heading text-[19px] font-bold leading-tight text-white">
              {content.form.title}
            </h2>
            <p className="mt-1 text-[12px] leading-snug text-agency-dim">
              {content.form.subtitle}
            </p>
            <p className="mt-1 font-heading text-[10px] font-medium leading-snug text-red-400">
              {content.form.urgencyNote}
            </p>

            <form onSubmit={handleSubmit} className="mt-3 space-y-2.5">
              {content.form.fields.map((field) => {
                const commonCls =
                  "w-full rounded-md border border-agency-border bg-agency-bg/70 px-3 py-[7px] text-[12.5px] text-white placeholder:text-agency-dim/60 focus:border-agency-green/60 focus:outline-none focus:ring-1 focus:ring-agency-green/40";
                return (
                  <div key={field.name}>
                    <label
                      htmlFor={`field-${field.name}`}
                      className="mb-1 block font-heading text-[10.5px] font-semibold uppercase tracking-wider text-agency-text/85"
                    >
                      {field.label}
                      {field.required && <span className="ml-1 text-agency-green">*</span>}
                    </label>
                    {field.type === "select" ? (
                      <select
                        id={`field-${field.name}`}
                        name={field.name}
                        required={field.required}
                        value={values[field.name] ?? ""}
                        onChange={(e) => setField(field.name, e.target.value)}
                        className={`${commonCls} appearance-none [&>option]:bg-agency-panel`}
                      >
                        <option value="" disabled>
                          {field.placeholder}
                        </option>
                        {field.options?.map((opt) => (
                          <option key={opt} value={opt}>
                            {opt}
                          </option>
                        ))}
                      </select>
                    ) : field.type === "textarea" ? (
                      <textarea
                        id={`field-${field.name}`}
                        name={field.name}
                        required={field.required}
                        rows={3}
                        placeholder={field.placeholder}
                        value={values[field.name] ?? ""}
                        onChange={(e) => setField(field.name, e.target.value)}
                        className={`${commonCls} resize-none`}
                      />
                    ) : (
                      <input
                        id={`field-${field.name}`}
                        name={field.name}
                        type={field.type}
                        required={field.required}
                        placeholder={field.placeholder}
                        value={values[field.name] ?? ""}
                        onChange={(e) => setField(field.name, e.target.value)}
                        className={commonCls}
                      />
                    )}
                  </div>
                );
              })}

              <button
                type="submit"
                disabled={submitting}
                className="mt-1 inline-flex w-full items-center justify-center gap-2 rounded-md bg-agency-green px-5 py-2.5 font-heading text-[12.5px] font-bold tracking-wide text-agency-bg transition-all hover:shadow-[0_0_30px_rgba(82,222,79,0.5)] disabled:cursor-not-allowed disabled:opacity-70"
              >
                {submitting ? (
                  <Loader2 className="h-4 w-4 animate-spin" aria-hidden="true" />
                ) : (
                  <ArrowRight className="h-4 w-4" aria-hidden="true" />
                )}
                {content.form.submitLabel}
              </button>

              <p className="text-center text-[10px] leading-snug text-agency-dim/80">
                {content.form.disclaimer}
              </p>
            </form>
          </div>
        </div>
      </div>

      {/* Bottom glow beam line, like the reference */}
      <div className="hero-glow-line pointer-events-none absolute inset-x-0 bottom-0" aria-hidden="true" />
    </section>
  );
}
