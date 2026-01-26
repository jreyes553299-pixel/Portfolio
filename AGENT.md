PROJECT: KINETIC DEVELOPER PORTFOLIO
MODE: Anti-Gravity X (Gemini 3 Pro + Claude Opus 4.5)
1. PROJECT CONTEXT
This is a high-performance personal portfolio for a Student Developer. It serves two purposes:

Showcase: Demonstrates "Kinetic UI", Glassmorphism 2.0, and "Product Thinking".

Platform: A fully functional web app with an Admin Dashboard, Guestbook, and Real-time Analytics.

2. TECH STACK (STRICT)
Frontend: Next.js 15 (App Router), React 19, TypeScript. 

Styling: Tailwind CSS (with tailwind-merge and clsx), Framer Motion. 

Backend: Supabase (PostgreSQL, Auth, Storage, Realtime).

Icons: Lucide React.

Fonts: Inter (Sans), JetBrains Mono (Code).

3. DESIGN SYSTEM: "KINETIC GLASS"
Aggressively enforce these visual rules to avoid the "Generic AI" look:

Glassmorphism 2.0: Never use simple opacity. Use the "layered" technique:

Base: bg-black/40

Blur: backdrop-blur-md

Border: border-white/10

Texture: Overlay a subtle noise pattern SVG on all glass cards.

Bento Grids: All lists (Projects, Skills) must use CSS Grid with varying cell spans (1x1, 2x1, 2x2).

Motion:

Elements must not simply "appear". Use framer-motion for staggered entry animations.

Buttons must have "micro-interactions" (scale down on click, glow on hover).

4. CODING RULES & CONSTRAINTS
A. TypeScript & Safety
NO any types: If you are unsure, define a generic or use unknown with a guard.

Strict Interfaces: All database types must be imported from @/types/database.types.ts.

Props: explicitly type all Component Props.

B. Next.js 15 Architecture
Server Components (RSC): Default to Server Components. Only add "use client" when interactivity (useState, onClick) is strictly required.

Server Actions: Use Server Actions (@/actions/*) for all mutations (Guestbook post, Project update). DO NOT use API Routes (/api/*) unless necessary for webhooks.

Images: Always use next/image with proper sizes prop to prevent layout shift.

C. Supabase & Database
RLS Policy: Row Level Security must be enabled on ALL tables.

Public: Read-only access to projects and guestbook.

Admin: Full write access to projects (Owner only).

Type Generation: Run npx supabase gen types after schema changes.

5. AGENT WORKFLOW PROTOCOLS
Protocol: BLUEPRINT_FIRST
Before writing any code for a complex feature (e.g., "Interactive Skill Tree"):

Analyze the plan.md file.

Check types.ts for existing data structures.

If the plan is ambiguous, ask the user for clarification before generating code.

Protocol: NO_HALLUCINATIONS
Do not import packages that are not in package.json.

If a new package is needed (e.g., react-vertical-timeline-component), explicitly ask the user to install it first.

Protocol: FILE_INTEGRITY
If a file exceeds 250 lines, propose a refactor to split it into smaller hooks or utility functions.

Keep "Business Logic" separate from "UI Components".