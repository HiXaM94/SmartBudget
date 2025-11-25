# IMPORTANT: CRUD Pages Need Complete Rewrite

## The Problem

The CRUD pages (create/edit forms) are currently showing the modern sidebar BUT still using the old Bootstrap layout structure (containers, cards, etc.). This causes:
- ❌ Broken layout (content not properly aligned)
- ❌ Mixed old and new styles
- ❌ Inconsistent appearance

## The Solution

ALL CRUD pages need to be **completely rewritten** to use the modern layout template system, just like the index pages.

## What Needs to Be Done

### Pages That Need Complete Rewrite:

1. ✅ **accounts/create.php** - DONE (already modernized)
2. ❌ **accounts/edit.php** - NEEDS REWRITE
3. ✅ **transactions/create.php** - DONE (just fixed)
4. ❌ **transactions/edit.php** - NEEDS REWRITE
5. ❌ **goals/create.php** - NEEDS REWRITE
6. ❌ **goals/edit.php** - NEEDS REWRITE
7. ❌ **goals/add_progress.php** - NEEDS REWRITE
8. ❌ **community/create.php** - NEEDS REWRITE
9. ❌ **community/edit.php** - NEEDS REWRITE

## Modern CRUD Page Template

Here's the correct structure for CRUD pages:

```php
<?php
// Set page variables
$page_title = 'Page Title';
$page_heading = 'Page Heading';

// Page content
ob_start();
?>

<div style="max-width: 900px; margin: 0 auto;">
    <div class="panel">
        <div class="panel-header">
            <h2 class="panel-title">
                <i class="fas fa-icon text-blue"></i>
                Form Title
            </h2>
        </div>
        <div class="panel-body">
            <!-- Error messages -->
            <?php if (isset($error)): ?>
                <div style="background: rgba(239, 68, 68, 0.1); border-left: 4px solid var(--danger-red); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                    <p style="margin: 0; color: var(--danger-red);"><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <form method="POST">
                <!-- Form fields using filter-group and filter-input classes -->
                <div class="filter-group" style="margin-bottom: 1.5rem;">
                    <label class="filter-label">Field Label *</label>
                    <input type="text" class="filter-input" name="field_name" required>
                </div>

                <!-- Buttons -->
                <div style="display: flex; gap: 1rem; justify-content: space-between; margin-top: 2rem;">
                    <a href="index.php?page=..." class="btn-secondary-modern">
                        <i class="fas fa-arrow-left"></i>
                        <span>Retour</span>
                    </a>
                    <button type="submit" class="btn-primary-modern">
                        <i class="fas fa-save"></i>
                        <span>Enregistrer</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
$page_content = ob_get_clean();

// Include layout
include __DIR__ . '/../partials/layout_modern.php';
?>
```

## Key Points

### ❌ DON'T Use:
- `<!DOCTYPE html>` (layout handles this)
- `<head>` tags (layout handles this)
- `<body>` tags (layout handles this)
- Bootstrap classes: `container`, `card`, `card-header`, `form-control`, `btn btn-primary`
- `include header.php` or `include header_modern.php` directly

### ✅ DO Use:
- `ob_start()` and `ob_get_clean()` to capture content
- `$page_title` and `$page_heading` variables
- Modern classes: `panel`, `panel-header`, `panel-body`, `filter-group`, `filter-input`, `btn-primary-modern`
- `include layout_modern.php` at the end

## Status

### Completed:
- ✅ accounts/create.php
- ✅ transactions/create.php

### In Progress:
- 🔄 All other CRUD pages need the same treatment

## Next Steps

I will now rewrite all remaining CRUD pages one by one to use the modern layout template.

---

**Note**: Simply changing `header.php` to `header_modern.php` is NOT enough. The entire page structure must be rewritten to use the layout template system.
