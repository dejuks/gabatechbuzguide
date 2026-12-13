import type { NextConfig } from "next";

// Keep this a little above PRODUCT_FILE_MAX_KB in the Laravel .env.
const uploadLimit = "55mb";

const nextConfig: NextConfig = {
  // Self-contained build, the easiest form to upload to cPanel.
  output: "standalone",
  turbopack: {
    root: process.cwd(),
  },
  experimental: {
    serverActions: { bodySizeLimit: uploadLimit },
    proxyClientMaxBodySize: uploadLimit,
  },
};

export default nextConfig;
