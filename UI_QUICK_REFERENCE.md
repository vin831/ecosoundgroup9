# 🚀 UI Quick Reference - EcoSound AI Monitor

## Mabilis na Gabay sa Paggamit ng Bagong UI

### 📦 Setup (One-time)

```html
<!-- Add sa <head> ng iyong PHP file -->
<link rel="stylesheet" href="assets/css/animations.css">
<link rel="stylesheet" href="assets/css/enhanced-ui.css">

<!-- Add bago </body> -->
<script src="assets/js/ui-enhancements.js"></script>
```

---

## 🎨 Most Used Components

### 1. Cards
```html
<div class="card-enhanced animate-fade-in-up">
    <h3>Title</h3>
    <p>Content</p>
</div>
```

### 2. Buttons
```html
<button class="btn-modern btn-primary-modern">
    <i class="fas fa-save mr-2"></i> Save
</button>
```

### 3. Stat Cards
```html
<div class="stat-card-modern">
    <div class="stat-icon">
        <i class="fas fa-users"></i>
    </div>
    <h4>Total Users</h4>
    <p class="text-3xl font-bold" data-counter="1250">0</p>
</div>
```

### 4. Badges
```html
<span class="badge-modern badge-success">Active</span>
<span class="badge-modern badge-warning">Pending</span>
<span class="badge-modern badge-danger">Critical</span>
```

### 5. Alerts
```html
<div class="alert-modern alert-success">
    <i class="fas fa-check-circle"></i>
    <span>Success message!</span>
</div>
```

---

## ✨ Animation Classes

```html
<!-- Fade Animations -->
<div class="animate-fade-in">Fade in</div>
<div class="animate-fade-in-up">Fade in from bottom</div>
<div class="animate-fade-in-down">Fade in from top</div>

<!-- Scale Animation -->
<div class="animate-scale-in">Scale in</div>

<!-- Pulse Animation -->
<div class="animate-pulse">Pulsing</div>

<!-- Staggered (for lists) -->
<div class="animate-fade-in stagger-1">First</div>
<div class="animate-fade-in stagger-2">Second</div>
<div class="animate-fade-in stagger-3">Third</div>
```

---

## 🎯 Hover Effects

```html
<div class="hover-lift">Lifts on hover</div>
<div class="hover-scale">Scales on hover</div>
<div class="hover-glow">Glows on hover</div>
```

---

## 💻 JavaScript Functions

### Notifications
```javascript
// Success
showNotification('Saved successfully!', 'success');

// Warning
showNotification('Please check input', 'warning');

// Error
showNotification('An error occurred', 'danger');

// Info
showNotification('New update available', 'info');
```

### Loading States
```javascript
// Show loading
showLoading('#myElement');

// Hide loading
hideLoading('#myElement');
```

### Progress Bar
```javascript
// Animate to 75% in 1 second
animateProgress('#progressBar', 75, 1000);
```

### Copy to Clipboard
```javascript
copyToClipboard('Text to copy');
```

---

## 🎨 Common Patterns

### Dashboard Stat Grid
```html
<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div class="stat-card-modern animate-fade-in-up stagger-1">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <h4>Users</h4>
        <p class="text-3xl font-bold" data-counter="1250">0</p>
    </div>
    <!-- Repeat for other stats -->
</div>
```

### Feature Cards Grid
```html
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="feature-card-modern animate-fade-in-up">
        <div class="feature-icon-modern">
            <i class="fas fa-shield-alt"></i>
        </div>
        <h3>Feature Title</h3>
        <p>Description</p>
        <button class="btn-modern btn-primary-modern w-full">
            Learn More
        </button>
    </div>
    <!-- Repeat for other features -->
</div>
```

### Form with Enhanced Inputs
```html
<form>
    <div class="mb-4">
        <label class="block mb-2 font-semibold">Name</label>
        <input type="text" class="input-modern w-full focus-ring">
    </div>
    <button type="submit" class="btn-modern btn-primary-modern">
        Submit
    </button>
</form>
```

### Table
```html
<table class="table-modern">
    <thead>
        <tr>
            <th>Name</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Item 1</td>
            <td><span class="badge-modern badge-success">Active</span></td>
            <td><button class="btn-modern btn-primary-modern">Edit</button></td>
        </tr>
    </tbody>
</table>
```

---

## 🎨 Color Classes

### Text Colors
```html
<p class="text-green-600">Primary text</p>
<p class="text-gray-600">Secondary text</p>
<p class="text-red-600">Error text</p>
```

### Background Colors
```html
<div class="bg-green-100">Light green background</div>
<div class="bg-green-600">Primary background</div>
<div class="bg-gray-50">Light gray background</div>
```

---

## 📱 Responsive Classes

```html
<!-- Hidden on mobile, visible on desktop -->
<div class="hidden md:block">Desktop only</div>

<!-- Full width on mobile, half on desktop -->
<div class="w-full md:w-1/2">Responsive width</div>

<!-- Stack on mobile, grid on desktop -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Items -->
</div>
```

---

## 🔥 Pro Tips

1. **Stagger animations** para sa lists:
   ```html
   <div class="animate-fade-in stagger-1">Item 1</div>
   <div class="animate-fade-in stagger-2">Item 2</div>
   <div class="animate-fade-in stagger-3">Item 3</div>
   ```

2. **Combine effects**:
   ```html
   <div class="card-enhanced hover-lift animate-fade-in-up">
       Best of all worlds!
   </div>
   ```

3. **Use tooltips** for help text:
   ```html
   <button data-tooltip="Click to save">
       <i class="fas fa-save"></i>
   </button>
   ```

4. **Add icons** sa buttons:
   ```html
   <button class="btn-modern btn-primary-modern">
       <i class="fas fa-save mr-2"></i> Save
   </button>
   ```

5. **Use counters** for stats:
   ```html
   <p data-counter="1250">0</p>
   <!-- Automatically animates when scrolled into view -->
   ```

---

## 🎯 Common Use Cases

### Success Message
```javascript
showNotification('Changes saved successfully!', 'success', 3000);
```

### Loading Data
```javascript
showLoading('#dataTable');
fetch('/api/data')
    .then(response => response.json())
    .then(data => {
        // Update table
        hideLoading('#dataTable');
    });
```

### Progress Update
```javascript
animateProgress('#uploadProgress', 100, 2000);
```

### Copy Button
```html
<button onclick="copyToClipboard('Text to copy')">
    <i class="fas fa-copy"></i> Copy
</button>
```

---

## 📖 More Info

- **Full Guide**: `UI_ENHANCEMENTS_GUIDE.md`
- **Demo Page**: `ui-demo.php`
- **Summary**: `UI_IMPROVEMENTS_SUMMARY.md`

---

## 🆘 Quick Troubleshooting

### Animations not working?
```html
<!-- Make sure CSS is loaded -->
<link rel="stylesheet" href="assets/css/animations.css">
```

### JavaScript functions not working?
```html
<!-- Make sure JS is loaded -->
<script src="assets/js/ui-enhancements.js"></script>
```

### Styles not applying?
```bash
# Rebuild Tailwind CSS
npm run build-css
```

### Clear browser cache
```
Ctrl + Shift + R (Windows/Linux)
Cmd + Shift + R (Mac)
```

---

**Quick Reference v1.0** | EcoSound AI Monitor
