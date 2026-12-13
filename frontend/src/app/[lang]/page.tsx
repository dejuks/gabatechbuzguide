
import type { Metadata } from "next";
import Link from "next/link";
import { notFound } from "next/navigation";
import ArticleCard from "@/components/ArticleCard";
import ProductCard from "@/components/ProductCard";
import SiteHeader, { Brand } from "@/components/SiteHeader";
import { publicList, type Article, type Page, type Product } from "@/lib/api";
import { getDictionary } from "@/lib/dictionaries";
import { alternates, direction, isLocale } from "@/lib/i18n";

const categories = [
  {
    number: "01",
    title: "Software & Technology",
    description: "Software guides, programming, web development and digital solutions.",
    icon: "⌘",
    color: "blue",
    href: "#articles",
  },
  {
    number: "02",
    title: "Business Management",
    description: "Practical knowledge for building, managing and growing businesses.",
    icon: "▤",
    color: "orange",
    href: "#articles",
  },
  {
    number: "03",
    title: "Accounting & Finance",
    description: "Understand accounting, financial planning, budgets and business numbers.",
    icon: "＄",
    color: "green",
    href: "#tools",
  },
  {
    number: "04",
    title: "AI & Productivity",
    description: "Discover AI tools and smarter ways to work and solve problems.",
    icon: "✳",
    color: "purple",
    href: "#articles",
  },
];

const articles = [
  {
    category: "BUSINESS",
    title: "How to Create a Practical Business Budget",
    description: "Learn how to plan income, expenses and cash flow using a structured budget.",
    read: "8 min read",
    number: "01",
    color: "article-blue",
  },
  {
    category: "TECHNOLOGY",
    title: "Essential Software Tools for Small Businesses",
    description: "Explore useful digital tools for accounting, communication and operations.",
    read: "7 min read",
    number: "02",
    color: "article-purple",
  },
  {
    category: "ARTIFICIAL INTELLIGENCE",
    title: "Practical Ways to Use AI at Work",
    description: "Understand how AI can support everyday tasks and improve productivity.",
    read: "6 min read",
    number: "03",
    color: "article-orange",
  },
];

const tools = [
  { icon: "％", title: "Profit Margin Calculator", description: "Calculate gross and net profit margins." },
  { icon: "▥", title: "Business Budget Planner", description: "Organize income and business expenses." },
  { icon: "↗", title: "Break-even Calculator", description: "Estimate the sales needed to cover costs." },
];

type Props = { params: Promise<{ lang: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { lang } = await params;
  return isLocale(lang) ? { alternates: alternates(lang) } : {};
}

export default async function Home({ params }: Props) {
  const { lang } = await params;
  if (!isLocale(lang)) notFound();

  const t = getDictionary(lang);
  const latest = (await publicList<Page<Product>>("/products", lang))?.data.slice(0, 3) ?? [];

  const posts = (await publicList<Page<Article>>("/articles", lang))?.data.slice(0, 3) ?? [];

  return (
    <main>
      <SiteHeader lang={lang} />

      {/* This copy is not translated yet, so it stays English and left-to-right. */}
      <div lang="en" dir="ltr">
      <div className="announcement">
        Practical knowledge for technology, business and finance.
        <span> Explore TechBizGuide →</span>
      </div>

      <section className="hero">
        <div className="hero-grid container">
          <div className="hero-content">
            <div className="eyebrow">
              <span className="eyebrow-dot" />
              KNOWLEDGE THAT MOVES BUSINESS FORWARD
            </div>

            <h1>
              Understand technology.
              <br />
              <span>Build smarter business.</span>
            </h1>

            <p className="hero-description">
              Practical guides, useful digital tools and expert-informed
              resources to help you work smarter, manage finances and
              understand technology.
            </p>

            <div className="hero-actions">
              <Link href="#articles" className="button-primary">
                Explore Articles <span>→</span>
              </Link>
              <Link href="#tools" className="button-secondary">
                Discover Free Tools
              </Link>
            </div>

            <div className="hero-trust">
              <div className="trust-item">
                <strong>Technology</strong>
                <span>Learn & build</span>
              </div>
              <div className="trust-divider" />
              <div className="trust-item">
                <strong>Business</strong>
                <span>Plan & grow</span>
              </div>
              <div className="trust-divider" />
              <div className="trust-item">
                <strong>Finance</strong>
                <span>Understand & manage</span>
              </div>
            </div>
          </div>

          <div className="hero-visual">
            <div className="visual-glow" />
            <div className="visual-card main-visual-card">
              <div className="visual-top">
                <span className="visual-label">YOUR KNOWLEDGE HUB</span>
                <span className="visual-status">● EXPLORE</span>
              </div>

              <div className="visual-heading">
                Ideas into
                <br />
                <span>action.</span>
              </div>

              <p>Learn something useful. Apply it. Move forward.</p>

              <div className="visual-lines">
                <div><span>Technology</span><i style={{ width: "82%" }} /></div>
                <div><span>Business</span><i style={{ width: "68%" }} /></div>
                <div><span>Finance</span><i style={{ width: "76%" }} /></div>
              </div>

              <div className="visual-bottom">
                <span>TECHBIZGUIDE</span>
                <span>01 / 04</span>
              </div>
            </div>

            <div className="floating-card floating-top">
              <span className="floating-icon">✳</span>
              <div><strong>AI & Innovation</strong><small>Explore new possibilities</small></div>
            </div>

            <div className="floating-card floating-bottom">
              <span className="floating-icon orange-icon">↗</span>
              <div><strong>Business Growth</strong><small>Make informed decisions</small></div>
            </div>
          </div>
        </div>
      </section>

      <section className="search-section">
        <div className="container search-box">
          <div>
            <strong>What do you want to learn today?</strong>
            <span>Explore practical guides, tutorials and tools.</span>
          </div>
          <form action={`/${lang}/products`} method="GET" className="search-form">
            <span>⌕</span>
            <input
              type="search"
              name="q"
              placeholder="Search technology, business, finance..."
              aria-label="Search articles"
            />
            <button type="submit">Search</button>
          </form>
        </div>
      </section>

      <section className="section container" id="categories">
        <div className="section-heading">
          <div>
            <span className="section-label">EXPLORE OUR KNOWLEDGE HUB</span>
            <h2>Knowledge for every next step.</h2>
            <p>Discover practical information across four essential areas.</p>
          </div>
          <Link href="#articles" className="text-link">Explore topics ↗</Link>
        </div>

        <div className="category-grid">
          {categories.map((category) => (
            <Link href={category.href} className="category-card" key={category.number}>
              <div className={`category-icon ${category.color}`}>{category.icon}</div>
              <span className="category-number">{category.number}</span>
              <h3>{category.title}</h3>
              <p>{category.description}</p>
              <span className="card-arrow">Explore topic ↗</span>
            </Link>
          ))}
        </div>
      </section>

      {latest.length > 0 && (
        <section className="section container" dir={direction(lang)} lang={lang}>
          <div className="section-heading">
            <h2>{t.latestProducts}</h2>
            <Link href={`/${lang}/products`} className="text-link">{t.viewAll}</Link>
          </div>
          <div className="article-grid">
            {latest.map((product) => <ProductCard key={product.slug} product={product} lang={lang} />)}
          </div>
        </section>
      )}

      {posts.length > 0 ? (
        <section className="section articles-section" id="articles" dir={direction(lang)} lang={lang}>
          <div className="container">
            <div className="section-heading">
              <h2>{t.latestArticles}</h2>
              <Link href={`/${lang}/news`} className="text-link">{t.viewAll}</Link>
            </div>
            <div className="article-grid">
              {posts.map((post) => <ArticleCard key={post.slug} article={post} lang={lang} />)}
            </div>
          </div>
        </section>
      ) : (
      <section className="section articles-section" id="articles">
        <div className="container">
          <div className="section-heading">
            <div>
              <span className="section-label">LEARN SOMETHING USEFUL</span>
              <h2>Explore our latest guides.</h2>
              <p>Practical knowledge explained in a clear and accessible way.</p>
            </div>
            <Link href="#categories" className="text-link">All topics ↗</Link>
          </div>

          <div className="article-grid">
            {articles.map((article) => (
              <article className="article-card" key={article.number}>
                <div className={`article-art ${article.color}`}>
                  <span className="art-number">{article.number}</span>
                  <span className="art-symbol">
                    {article.number === "01" ? "▥" : article.number === "02" ? "⌘" : "✳"}
                  </span>
                  <span className="art-brand">TECHBIZGUIDE</span>
                </div>
                <div className="article-content">
                  <span className="article-category">{article.category}</span>
                  <h3>{article.title}</h3>
                  <p>{article.description}</p>
                  <div className="article-meta">
                    <span>{article.read}</span>
                    <span>Guide · Coming soon</span>
                  </div>
                </div>
              </article>
            ))}
          </div>
        </div>
      </section>
      )}

      <section className="section container" id="tools">
        <div className="tools-banner">
          <div className="tools-intro">
            <span className="section-label light-label">FREE DIGITAL RESOURCES</span>
            <h2>Useful tools.<br />Better decisions.</h2>
            <p>
              Make everyday business calculations easier with practical
              online tools and resources.
            </p>
            <Link href="#tool-list" className="button-light">Explore online tools →</Link>
          </div>

          <div className="tools-list" id="tool-list">
            {tools.map((tool, index) => (
              <div className="tool-item" key={tool.title}>
                <div className="tool-icon">{tool.icon}</div>
                <div>
                  <strong>{tool.title}</strong>
                  <span>{tool.description}</span>
                </div>
                <span className="tool-number">0{index + 1}</span>
              </div>
            ))}
          </div>
        </div>
      </section>

      <section className="section scripts-section" id="scripts">
        <div className="container scripts-layout">
          <div>
            <span className="section-label">THE DEVELOPER CORNER</span>
            <h2>Code worth sharing.<br /><span>Knowledge worth keeping.</span></h2>
            <p>
              Discover useful scripts, explore code examples and learn
              how developers solve real-world problems.
            </p>
            <Link href="#script-library" className="button-primary">
              Explore Script Library →
            </Link>
          </div>

          <div className="code-window" id="script-library">
            <div className="code-header">
              <div className="code-dots"><i /><i /><i /></div>
              <span>hello_world.py</span>
              <span>PYTHON</span>
            </div>
            <pre><code>
<span className="code-purple">def</span> <span className="code-yellow">welcome</span>():
{"\n"}    message = <span className="code-green">"Welcome to TechBizGuide!"</span>
{"\n"}    <span className="code-purple">return</span> message
{"\n\n"}<span className="code-blue">print</span>(welcome())
            </code></pre>
            <div className="code-footer">
              <span>● Example code preview</span>
              <span>Learn · Build · Share</span>
            </div>
          </div>
        </div>
      </section>

      <section className="newsletter-section">
        <div className="container newsletter-inner">
          <div>
            <span className="section-label light-label">STAY INFORMED</span>
            <h2>Useful knowledge, delivered.</h2>
            <p>Get updates on technology, business and practical digital resources.</p>
          </div>
          <form action="#" className="newsletter-form">
            <input type="email" placeholder="Enter your email address" aria-label="Email address" required />
            <button type="submit">Subscribe →</button>
          </form>
        </div>
      </section>

      <footer className="site-footer">
        <div className="container">
          <div className="footer-main">
            <div className="footer-about">
              <Brand lang={lang} className="footer-brand" />
              <p>
                A practical knowledge platform for software, technology,
                business and finance.
              </p>
            </div>

            <div className="footer-column">
              <strong>Explore</strong>
              <Link href={`/${lang}/news?category=technology`}>Technology</Link>
              <Link href={`/${lang}/news?category=business`}>Business</Link>
              <Link href={`/${lang}/news?category=accounting-finance`}>Finance</Link>
              <Link href="#scripts">Scripts Library</Link>
            </div>

            <div className="footer-column">
              <strong>Resources</strong>
              <Link href="#tools">Online Tools</Link>
              <Link href={`/${lang}/tutorials`}>Tutorials</Link>
              <Link href="#scripts">Code Examples</Link>
            </div>

            <div className="footer-column">
              <strong>Company</strong>
              <Link href={`/${lang}/about`}>About Us</Link>
              <Link href={`/${lang}/contact`}>Contact</Link>
              <Link href={`/${lang}/privacy-policy`}>Privacy Policy</Link>
              <Link href={`/${lang}/editorial-policy`}>Editorial Policy</Link>
            </div>
          </div>

          <div className="footer-bottom">
            <span>© {new Date().getFullYear()} TechBizGuide. All rights reserved.</span>
            <span>Knowledge. Technology. Progress.</span>
          </div>
        </div>
      </footer>
      </div>
    </main>
  );
}
