# TaleDaily - Static HTML/CSS/JS Website

This is the complete static HTML/CSS/JavaScript version of the TaleDaily website, converted from React.

## 📁 File Structure

```
public/
├── index.html          # Homepage with hero carousel and all sections
├── about.html          # About Us page
├── stories.html        # All Stories page with filtering
├── contact.html        # Contact page with form
├── terms.html          # Terms & Conditions
├── privacy.html        # Privacy Policy
├── story.html          # Story detail page (dynamic)
├── 404.html           # 404 error page
├── css/
│   └── styles.css     # Complete stylesheet (~1000+ lines)
├── js/
│   ├── data.js        # All 28 stories data
│   ├── main.js        # Main JavaScript functionality
│   └── carousel.js    # Hero carousel functionality
└── README.md          # This file
```

## ✨ Features

- **Fully Responsive Design** - Works perfectly on mobile, tablet, and desktop
- **Hero Carousel** - Auto-playing carousel with 5 hero stories
- **28 Unique Stories** - No duplicates across the entire site
- **Story Filtering** - Filter by category (All, Trending, Lifestyle, Culture, Real Stories)
- **Dynamic Story Pages** - Story detail pages with related content
- **Working Forms** - Contact form and newsletter subscriptions
- **Mobile Navigation** - Hamburger menu for mobile devices
- **Smooth Animations** - CSS transitions throughout
- **Clean Typography** - Professional editorial design

## 🚀 How to Use

### Option 1: Simple File Server
Just open `index.html` in any modern web browser. All pages are linked and functional.

### Option 2: Local Development Server
For better testing with proper paths:

```bash
# Using Python 3
python -m http.server 8000

# Using Node.js (http-server)
npx http-server

# Using PHP
php -S localhost:8000
```

Then visit `http://localhost:8000`

### Option 3: Deploy to Web Hosting
Upload all files to any web hosting service:
- Netlify (drag & drop the `public` folder)
- Vercel
- GitHub Pages
- Any traditional web host (cPanel, etc.)

## 📄 Pages

1. **Homepage (index.html)** - Hero carousel, featured stories, editorial process, masonry layout, editor's picks
2. **About (about.html)** - Mission, values, what we cover, commitment
3. **Stories (stories.html)** - All 28 stories with category filtering
4. **Contact (contact.html)** - Contact information and working form
5. **Terms (terms.html)** - Terms & Conditions
6. **Privacy (privacy.html)** - Privacy Policy
7. **Story Detail (story.html)** - Dynamic story page with related stories
8. **404 (404.html)** - Error page

## 🎨 Customization

### Colors
Edit the CSS variables in `css/styles.css`:

```css
:root {
  --color-blue-600: #2563eb;
  --color-purple-600: #9333ea;
  /* ... etc */
}
```

### Stories
Edit the stories data in `js/data.js`:

```javascript
const heroStories = [
  {
    id: "hero-1",
    title: "Your Story Title",
    excerpt: "Story excerpt...",
    content: "Full story content...",
    category: "Category",
    image: "image-url",
    author: "Author Name",
    date: "2026-02-02"
  }
  // ... more stories
];
```

### Contact Details
Update contact information in all HTML files:
- Phone: +1-832-493-2324
- Email: trendy@taledaily.site

## 🔧 Technical Details

- **No Build Process** - Pure HTML/CSS/JS, no compilation needed
- **No Dependencies** - No external libraries or frameworks
- **Vanilla JavaScript** - Modern ES6+ syntax
- **CSS Grid & Flexbox** - Modern layout techniques
- **Custom CSS** - No Tailwind or other CSS frameworks
- **Mobile-First** - Responsive breakpoints at 640px, 768px, 1024px
- **Semantic HTML** - Proper HTML5 structure
- **Accessible** - ARIA labels and semantic elements

## 📱 Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers (iOS Safari, Chrome Android)

## 📞 Contact Information

- **Phone:** +1-832-493-2324
- **Email:** trendy@taledaily.site
- **Location:** United States

## 📝 License

© 2026 TaleDaily.site. All rights reserved.

---

**Note:** This is a static conversion of the React-based TaleDaily website. All functionality has been preserved using vanilla JavaScript.
