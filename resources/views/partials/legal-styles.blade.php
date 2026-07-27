<style>
  .privacy-page {
    background: var(--off-white);
  }
  .privacy-hero {
    background: #0b4778;
    color: var(--white);
    padding: 150px 0 80px;
  }
  .privacy-kicker {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    color: var(--light-blue-primary);
    font-size: .78rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin-bottom: 1.1rem;
  }
  .privacy-hero h1 {
    font-family: var(--font-display);
    font-size: clamp(2.8rem, 5vw, 4.5rem);
    font-weight: 400;
    line-height: 1.1;
    margin-bottom: 1rem;
  }
  .privacy-hero h1 em {
    color: var(--light-blue-primary);
  }
  .privacy-hero p {
    max-width: 680px;
    color: rgba(255,255,255,.72);
    font-size: 1.03rem;
  }
  .privacy-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem 1.5rem;
    margin-top: 1.6rem;
    color: rgba(255,255,255,.72);
    font-size: .86rem;
  }
  .privacy-meta span {
    display: inline-flex;
    align-items: center;
    gap: .45rem;
  }
  .privacy-meta i {
    color: var(--light-primary);
  }
  .privacy-content {
    padding: 5rem 0;
  }
  .privacy-layout {
    display: grid;
    grid-template-columns: 240px minmax(0, 1fr);
    gap: 2rem;
    align-items: start;
  }
  .privacy-toc {
    position: sticky;
    top: 110px;
    background: var(--white);
    border: 1px solid rgba(11,31,58,.08);
    border-radius: 8px;
    padding: 1.2rem;
    box-shadow: var(--shadow-card);
  }
  .privacy-toc p {
    color: var(--navy);
    font-size: .76rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    margin-bottom: .8rem;
  }
  .privacy-toc a {
    display: block;
    color: var(--text-muted);
    text-decoration: none;
    font-size: .9rem;
    padding: .45rem 0;
    border-bottom: 1px solid rgba(11,31,58,.06);
  }
  .privacy-toc a:last-child {
    border-bottom: 0;
  }
  .privacy-toc a:hover {
    color: var(--light-primary);
  }
  .privacy-card {
    background: var(--white);
    border: 1px solid rgba(11,31,58,.08);
    border-radius: 8px;
    padding: clamp(1.4rem, 3vw, 2.6rem);
    box-shadow: var(--shadow-card);
  }
  .privacy-section {
    padding: 0 0 2rem;
    margin-bottom: 2rem;
    border-bottom: 1px solid rgba(11,31,58,.08);
    scroll-margin-top: 115px;
  }
  .privacy-section:last-child {
    border-bottom: 0;
    margin-bottom: 0;
    padding-bottom: 0;
  }
  .privacy-section h2 {
    font-family: var(--font-display);
    color: var(--navy);
    font-size: 1.65rem;
    margin-bottom: .9rem;
  }
  .privacy-section p,
  .privacy-section li {
    color: var(--text-muted);
    line-height: 1.75;
  }
  .privacy-section ul {
    padding-left: 1.2rem;
    margin: 0;
  }
  .privacy-section li {
    margin-bottom: .55rem;
  }
  .privacy-contact {
    display: flex;
    flex-wrap: wrap;
    gap: .85rem;
    margin-top: 1rem;
  }
  .privacy-contact span {
    display: inline-flex;
    align-items: center;
    gap: .5rem;
    background: var(--smoke);
    color: var(--navy);
    border-radius: 8px;
    padding: .75rem 1rem;
    font-size: .92rem;
  }
  .privacy-contact i {
    color: var(--light-primary);
  }
  @media (max-width: 900px) {
    .privacy-layout {
      grid-template-columns: 1fr;
    }
    .privacy-toc {
      position: static;
    }
  }
</style>
