import type { Config } from "tailwindcss";

const config: Config = {
  content: [
    "./pages/**/*.{js,ts,jsx,tsx,mdx}",
    "./components/**/*.{js,ts,jsx,tsx,mdx}",
    "./app/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {
      colors: {
        canvas: {
          DEFAULT: "var(--canvas)",
          subtle: "var(--canvas-subtle)",
          muted: "var(--canvas-muted)",
        },
        surface: {
          DEFAULT: "var(--surface)",
          elevated: "var(--surface-elevated)",
          sunken: "var(--surface-sunken)",
          dark: "var(--surface-dark)",
        },
        ink: {
          DEFAULT: "var(--ink-primary)",
          muted: "var(--ink-muted)",
          faint: "var(--ink-faint)",
          inverted: "var(--ink-inverted)",
        },
        border: {
          hairline: "var(--border-hairline)",
          subtle: "var(--border-subtle)",
          strong: "var(--border-strong)",
        },
        terracotta: {
          DEFAULT: "var(--brand-terracotta)",
          hover: "var(--brand-terracotta-hover)",
          subtle: "var(--brand-terracotta-subtle)",
        },
        moss: {
          DEFAULT: "var(--brand-moss)",
          subtle: "var(--brand-moss-subtle)",
        },
        gold: {
          DEFAULT: "var(--brand-gold)",
          subtle: "var(--brand-gold-subtle)",
        },
      },
      fontFamily: {
        serif: ["var(--font-display)", "Georgia", "serif"],
        sans: ["var(--font-sans)", "system-ui", "-apple-system", "sans-serif"],
      },
      boxShadow: {
        tactile: "0 1px 2px 0 rgba(38, 34, 31, 0.04), 0 3px 8px -1px rgba(38, 34, 31, 0.05)",
        floating: "0 10px 25px -4px rgba(38, 34, 31, 0.08), 0 6px 12px -2px rgba(38, 34, 31, 0.04)",
        glowAccent: "0 0 0 1px rgba(194, 94, 46, 0.15), 0 4px 16px -2px rgba(194, 94, 46, 0.12)",
      },
      borderRadius: {
        "3xl": "1.5rem",
        "4xl": "2rem",
      },
    },
  },
  plugins: [],
};

export default config;
