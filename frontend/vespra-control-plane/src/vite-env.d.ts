/// <reference types="vite/client" />

interface ImportMetaEnv {
  readonly VITE_COOLIFY_TOKEN?: string;
  readonly VITE_COOLIFY_API_BASE?: string;
}

interface ImportMeta {
  readonly env: ImportMetaEnv;
}
