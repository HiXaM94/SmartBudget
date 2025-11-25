# SmartBudget - Modern Dashboard UI

## Overview
A clean, modern personal finance dashboard with a vertical sidebar layout designed for the SmartBudget web application.

## Features

### Design Highlights
- **Vertical Sidebar Navigation**: Fixed left sidebar with smooth navigation
- **Modern Color Palette**: Blue, green, red, and yellow color coding for financial categories
- **Premium Typography**: Inter font family for clean, professional look
- **Smooth Animations**: Fade-in animations for cards and panels
- **Responsive Design**: Mobile-friendly with collapsible sidebar
- **Glassmorphism Effects**: Modern UI with subtle shadows and depth

### Layout Structure

#### 1. Vertical Sidebar (Left)
- **Logo Section**: SmartBudget branding with icon
- **Navigation Menu**:
  - Menu Principal:
    - Dashboard (Tableau de Bord)
    - Accounts (Comptes)
    - Transactions
    - Goals (Objectifs)
  - Social:
    - Community (Communauté)
  - Autres:
    - Trash (Corbeille)
- **User Section**:
  - User avatar and name
  - User role display
  - Language dropdown (English, Français, العربية)

#### 2. Main Content Area (Right)
- **Top Bar**:
  - Page title
  - Mobile menu toggle
  - Logout button
  
- **Welcome Section**:
  - Personalized greeting with username
  
- **Stats Cards** (4 horizontally aligned):
  1. **Total Balance** (Blue)
     - Icon: Dirham coins
     - Shows: 0,00 DH
     - Subtitle: "Sur tous les comptes"
  
  2. **Monthly Income** (Green)
     - Icon: Downward arrow
     - Shows: 0,00 DH
     - Subtitle: "Revenus du mois en cours"
  
  3. **Monthly Expenses** (Red)
     - Icon: Upward arrow
     - Shows: 0,00 DH
     - Subtitle: "Dépenses du mois en cours"
  
  4. **Active Goals** (Yellow)
     - Icon: Target/bullseye
     - Shows: 0
     - Subtitle: "Objectifs en cours"

- **Action Panels** (4 panels in 2x2 grid):
  1. **Quick Actions**:
     - Create Transaction (Blue)
     - Create Account (Green)
     - Create Goal (Yellow)
     - Create Publication (Cyan)
  
  2. **Recent Transactions**:
     - Empty state with icon
     - "Add First Transaction" button
  
  3. **Community Activity**:
     - Empty state with icon
     - "View Discussions" button
  
  4. **Recent Goals**:
     - Empty state with icon
     - "Create Goal" button

## File Structure

```
smartbudget-php/
├── app/
│   ├── public/
│   │   └── assets/
│   │       └── css/
│   │           └── dashboard.css          # Main dashboard styles
│   └── views/
│       ├── dashboard/
│       │   ├── index.php                  # Original dashboard
│       │   └── index_modern.php           # New modern dashboard
│       └── partials/
│           ├── header.php                 # Original header
│           └── header_modern.php          # New sidebar header
└── preview_dashboard.php                  # Preview file for testing
```

## Color Scheme

### Primary Colors
- **Blue**: `#2563eb` - Balance, primary actions
- **Green**: `#10b981` - Income, success states
- **Red**: `#ef4444` - Expenses, danger states
- **Yellow**: `#f59e0b` - Goals, warnings

### Neutral Colors
- **Gray Scale**: From `#f9fafb` to `#111827`
- **Background**: `#f9fafb` (gray-50)
- **Cards**: `#ffffff` (white)

## Typography
- **Font Family**: Inter (Google Fonts)
- **Weights**: 300, 400, 500, 600, 700
- **Heading Sizes**: 1.75rem - 2rem
- **Body Text**: 1rem
- **Small Text**: 0.75rem - 0.875rem

## Responsive Breakpoints
- **Desktop**: > 768px (sidebar visible)
- **Mobile**: ≤ 768px (sidebar collapsible)

## Usage

### To Preview the Modern Dashboard:
1. Navigate to: `http://localhost/smartbudget-php/preview_dashboard.php`
2. The preview includes mock data and doesn't require authentication

### To Integrate into Main Application:
1. Update the dashboard controller to use `index_modern.php` instead of `index.php`
2. Or rename files:
   ```
   index.php → index_old.php
   index_modern.php → index.php
   ```

### To Use the Modern Header in Other Pages:
Replace the header include:
```php
// Old
<?php include __DIR__ . '/../partials/header.php'; ?>

// New
<?php include __DIR__ . '/../partials/header_modern.php'; ?>
```

And add the CSS:
```html
<link href="app/public/assets/css/dashboard.css" rel="stylesheet">
```

## Customization

### Changing Colors
Edit CSS variables in `dashboard.css`:
```css
:root {
    --primary-blue: #2563eb;
    --success-green: #10b981;
    --danger-red: #ef4444;
    --warning-yellow: #f59e0b;
}
```

### Adjusting Sidebar Width
```css
:root {
    --sidebar-width: 260px;  /* Change this value */
}
```

### Modifying Animations
```css
:root {
    --transition-fast: 150ms cubic-bezier(0.4, 0, 0.2, 1);
    --transition-base: 200ms cubic-bezier(0.4, 0, 0.2, 1);
    --transition-slow: 300ms cubic-bezier(0.4, 0, 0.2, 1);
}
```

## Browser Support
- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Accessibility Features
- Semantic HTML5 elements
- ARIA labels where appropriate
- Keyboard navigation support
- High contrast ratios for text
- Focus states for interactive elements

## Performance Optimizations
- CSS variables for consistent theming
- Hardware-accelerated animations (transform, opacity)
- Minimal JavaScript for interactions
- Optimized font loading

## Future Enhancements
- [ ] Dark mode toggle
- [ ] Chart visualizations for financial data
- [ ] Real-time data updates
- [ ] Advanced filtering and search
- [ ] Export functionality
- [ ] Notification center
- [ ] Customizable dashboard widgets

## Credits
- **Design System**: Custom design inspired by modern web applications
- **Icons**: Font Awesome 6.0
- **Fonts**: Google Fonts (Inter)
- **Color Palette**: Tailwind CSS inspired colors

## License
Part of the SmartBudget application.
