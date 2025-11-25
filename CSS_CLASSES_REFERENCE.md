# SmartBudget Modern Design - CSS Classes Quick Reference

## Layout Components

### Dashboard Container
```html
<div class="dashboard-container">
  <!-- Sidebar and main content -->
</div>
```

### Sidebar
```html
<aside class="sidebar">
  <div class="sidebar-logo">...</div>
  <nav class="sidebar-nav">...</nav>
  <div class="sidebar-user">...</div>
</aside>
```

### Main Content
```html
<main class="main-content">
  <div class="topbar">...</div>
  <div class="content">...</div>
</main>
```

---

## Stat Cards

```html
<div class="stats-grid">
  <div class="stat-card blue">
    <div class="stat-card-header">
      <div>
        <div class="stat-card-title">Title</div>
        <div class="stat-card-value">Value</div>
        <div class="stat-card-footer">Footer text</div>
      </div>
      <div class="stat-card-icon">
        <i class="fas fa-icon"></i>
      </div>
    </div>
  </div>
</div>
```

**Color Variants**: `blue`, `green`, `red`, `yellow`

---

## Panels

```html
<div class="panels-grid">
  <div class="panel">
    <div class="panel-header">
      <h2 class="panel-title">
        <i class="fas fa-icon"></i>
        Title
      </h2>
    </div>
    <div class="panel-body">
      Content
    </div>
  </div>
</div>
```

---

## Account Cards

```html
<div class="account-card courant">
  <div class="account-card-header">
    <div>
      <h3 class="account-card-title">Account Name</h3>
      <span class="account-card-type">Type</span>
    </div>
    <div class="account-card-icon">
      <i class="fas fa-wallet"></i>
    </div>
  </div>
  
  <div class="account-card-balance positive">1,234.56 DH</div>
  
  <div class="account-card-footer">
    <a href="#" class="account-card-btn primary">Action</a>
    <a href="#" class="account-card-btn">Action</a>
    <button class="account-card-btn danger">Delete</button>
  </div>
</div>
```

**Account Types**: `courant`, `epargne`, `investissement`  
**Balance States**: `positive`, `negative`

---

## Transaction Table

```html
<div class="transaction-table-wrapper">
  <table class="transaction-table">
    <thead>
      <tr>
        <th>Header</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>
          <span class="transaction-badge income">Category</span>
        </td>
        <td>
          <span class="transaction-amount income">+1,000 DH</span>
        </td>
      </tr>
    </tbody>
  </table>
</div>
```

**Badge Types**: `income`, `expense`  
**Amount Types**: `income`, `expense`

---

## Goal Cards

```html
<div class="goal-card">
  <div class="goal-card-header">
    <h3 class="goal-card-title">Goal Title</h3>
    <span class="goal-card-status active">Active</span>
  </div>
  
  <div class="goal-progress">
    <div class="goal-progress-bar">
      <div class="goal-progress-fill" style="width: 75%;"></div>
    </div>
    <div class="goal-progress-text">
      <span>Current</span>
      <span>75%</span>
      <span>Target</span>
    </div>
  </div>
</div>
```

**Status Types**: `active`, `completed`

---

## Community Post Cards

```html
<div class="post-card">
  <div class="post-card-header">
    <div class="post-avatar">A</div>
    <div class="post-author-info">
      <div class="post-author-name">Author Name</div>
      <div class="post-date">25/11/2025</div>
    </div>
  </div>
  
  <div class="post-content">
    Post content here...
  </div>
  
  <div class="post-actions">
    <button class="post-action-btn">
      <i class="fas fa-heart"></i>
      <span>Like</span>
    </button>
  </div>
</div>
```

---

## Filter Card

```html
<div class="filter-card">
  <form class="filter-grid">
    <div class="filter-group">
      <label class="filter-label">Label</label>
      <select class="filter-select">
        <option>Option</option>
      </select>
    </div>
    <div class="filter-group">
      <button class="filter-btn">Filter</button>
    </div>
  </form>
</div>
```

---

## Buttons

```html
<!-- Primary Modern Button -->
<a href="#" class="btn-primary-modern">
  <i class="fas fa-plus"></i>
  <span>Action</span>
</a>

<!-- Secondary Modern Button -->
<a href="#" class="btn-secondary-modern">
  <i class="fas fa-edit"></i>
  <span>Action</span>
</a>

<!-- Account Card Buttons -->
<button class="account-card-btn">Default</button>
<button class="account-card-btn primary">Primary</button>
<button class="account-card-btn danger">Danger</button>
```

---

## Empty States

```html
<div class="empty-state">
  <div class="empty-state-icon">
    <i class="fas fa-icon"></i>
  </div>
  <div class="empty-state-title">
    No items found
  </div>
  <p>Description text</p>
  <a href="#" class="empty-state-btn">
    <i class="fas fa-plus"></i>
    <span>Create First Item</span>
  </a>
</div>
```

**Button Variants**: `empty-state-btn`, `empty-state-btn green`, `empty-state-btn yellow`

---

## Summary Banner

```html
<div class="summary-banner">
  <div class="summary-banner-content">
    <div class="summary-banner-text">
      <h2>Main Value</h2>
      <p>Description</p>
    </div>
    <div class="summary-banner-icon">
      <i class="fas fa-icon"></i>
    </div>
  </div>
</div>
```

---

## Page Header

```html
<div class="page-header">
  <h1 class="page-header-title">
    <i class="fas fa-icon"></i>
    Page Title
  </h1>
  <div class="page-header-actions">
    <a href="#" class="btn-primary-modern">Action</a>
  </div>
</div>
```

---

## Utility Classes

### Text Colors
- `text-blue` - Primary blue
- `text-green` - Success green
- `text-red` - Danger red
- `text-yellow` - Warning yellow
- `text-gray` - Gray

### Background Colors
- `bg-blue` - Primary blue background
- `bg-green` - Success green background
- `bg-red` - Danger red background
- `bg-yellow` - Warning yellow background

---

## CSS Variables

```css
/* Colors */
--primary-blue: #2563eb;
--success-green: #10b981;
--danger-red: #ef4444;
--warning-yellow: #f59e0b;

/* Grays */
--gray-50 to --gray-900

/* Layout */
--sidebar-width: 260px;
--topbar-height: 70px;

/* Shadows */
--shadow-sm, --shadow-md, --shadow-lg, --shadow-xl

/* Border Radius */
--radius-sm, --radius-md, --radius-lg, --radius-xl

/* Transitions */
--transition-fast, --transition-base, --transition-slow
```

---

## Responsive Classes

### Grid Layouts
```html
<!-- Stats Grid (auto-fit, min 250px) -->
<div class="stats-grid">...</div>

<!-- Panels Grid (auto-fit, min 300px) -->
<div class="panels-grid">...</div>

<!-- Filter Grid (auto-fit, min 200px) -->
<div class="filter-grid">...</div>

<!-- Quick Actions Grid (2 columns) -->
<div class="quick-actions-grid">...</div>
```

### Mobile Menu
```html
<button class="mobile-menu-toggle" onclick="toggleMobileMenu()">
  <i class="fas fa-bars"></i>
</button>
```

---

## Animation Classes

```html
<!-- Fade in up animation -->
<div class="animate-fade-in-up">...</div>
```

---

## Flash Messages

```html
<div class="flash-message success">Success message</div>
<div class="flash-message error">Error message</div>
<div class="flash-message warning">Warning message</div>
<div class="flash-message info">Info message</div>
```

---

## Common Patterns

### Card with Icon and Value
```html
<div class="stat-card blue">
  <div class="stat-card-header">
    <div>
      <div class="stat-card-title">Label</div>
      <div class="stat-card-value">123</div>
    </div>
    <div class="stat-card-icon">
      <i class="fas fa-icon"></i>
    </div>
  </div>
</div>
```

### Action Button Group
```html
<div class="account-card-footer">
  <a href="#" class="account-card-btn primary">Primary</a>
  <a href="#" class="account-card-btn">Secondary</a>
  <button class="account-card-btn danger">Delete</button>
</div>
```

### Badge
```html
<span class="transaction-badge income">Income</span>
<span class="transaction-badge expense">Expense</span>
```

---

## Tips

1. **Always use CSS variables** for colors instead of hardcoded values
2. **Use semantic class names** that describe purpose, not appearance
3. **Combine utility classes** for quick styling
4. **Test responsiveness** at different breakpoints
5. **Use icons** from Font Awesome 6.0 for consistency

---

**Quick Reference Version**: 1.0  
**Last Updated**: 2025-11-25
