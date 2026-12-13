import Link from "next/link";

export default function NotFound() {
  return (
    <main className="container section">
      <h1>404</h1>
      <p>Page not found.</p>
      <Link href="/" className="text-link">Home</Link>
    </main>
  );
}
