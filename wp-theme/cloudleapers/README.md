# CloudLeapers WordPress Theme

## Installation

1. Zip the `cloudleapers` folder inside `wp-theme/`
2. Upload via **Appearance → Themes → Add New → Upload Theme** in WordPress admin
3. Activate the theme

## Page Setup

Create the following pages in WordPress and assign their templates:

| Page Title       | Slug           | Template        |
|------------------|----------------|-----------------|
| Home             | (set as front) | Home Page       |
| Products         | products       | Products        |
| Case Studies     | case-studies   | Case Studies    |
| Resource Planning| resources      | Resources       |
| About            | about          | About           |
| Team             | team           | Team            |
| Contact          | contact        | Contact         |

### Settings
- **Settings → Reading → Front page displays**: A static page → select "Home"
- **Settings → Permalinks**: Post name (`/%postname%/`)

## Optional: ACF Integration
Install [Advanced Custom Fields PRO](https://www.advancedcustomfields.com/) to make stats and content editable from admin. Without ACF, the theme uses hardcoded fallback values.

## Menu Setup
- Create a menu under **Appearance → Menus**
- Assign it to the "Primary Navigation" location
