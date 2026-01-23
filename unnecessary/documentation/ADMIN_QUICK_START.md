# ADMIN PANEL QUICK START GUIDE

## 🚀 Quick Start

### Access Admin Panel
```
URL: http://localhost/kgvs_site/admin/login.php
```

### Login Credentials
```
Email: admin@kgvs.org
Password: [Check database for hashed password]
```

---

## 📊 Dashboard Overview

After login, you'll see the dashboard with:
- **Total Members** - All registered members count + breakdown
- **Active Projects** - Ongoing projects vs total
- **New Messages** - Inquiries from contact form
- **Content Summary** - News articles + gallery images

Quick statistics at a glance!

---

## 👥 MANAGE MEMBERS

### Location
```
http://localhost/kgvs_site/admin/manage-members.php
```

### Features
- **View All Members** - See all registered members in a table
- **Member Photos** - Circular thumbnails for each member
- **Status Display** - Pending/Approved/Rejected badges
- **Approve Members** - Click "Approve" for pending members
- **Delete Members** - Remove members from database
- **Member Info** - See name, contact, email in one place

### Actions
1. Find pending member
2. Click "Approve" button
3. Membership ID auto-generated
4. To delete: Click trash icon, confirm

---

## 🖼️ MANAGE GALLERY

### Location
```
http://localhost/kgvs_site/admin/manage-gallery.php
```

### Upload Images
1. Enter image caption
2. Select JPG/PNG/GIF file (max 5MB)
3. Click "Add to Gallery"
4. See instant success message

### View Gallery
- Professional grid layout
- Image thumbnails with captions
- Delete button on each image

### Image Requirements
- Format: JPG, PNG, or GIF
- Max Size: 5MB
- Recommended: 1200x800px for best display

---

## 📋 MANAGE PROJECTS

### Location
```
http://localhost/kgvs_site/admin/manage-projects.php
```

### Add Project
1. Fill form fields:
   - **Project Title** - Name of the project
   - **Funding Agency** - E.g., NABARD, NRLM
   - **Location** - Block/Village/District
   - **Status** - Ongoing or Completed
   - **Image** - Project banner (JPG/PNG, max 5MB)
2. Click "Save Project"

### View Projects
- See all projects in a table
- View project images
- Check status and funding agency
- Delete projects if needed

---

## 📰 MANAGE NEWS

### Location
```
http://localhost/kgvs_site/admin/manage-news.php
```

### Publish News
1. Enter **Title** - News headline
2. Write **Content** - News article text
3. Optionally upload **Featured Image**
4. Click "Publish News"

### View Published
- See all news articles in a table
- View thumbnails of featured images
- Check publication dates
- Delete articles if needed

### Tips
- Write engaging headlines
- Keep content concise
- Use featured image for visual appeal
- Check for typos before publishing

---

## 💬 MANAGE MESSAGES

### Location
```
http://localhost/kgvs_site/admin/messages.php
```

### View Inquiries
- See all contact form submissions
- View sender name and email
- Read subject and full message
- See submission date/time

### Actions
- **Reply** - Click email to open mail client
- **Delete** - Remove inquiry from inbox
- Total inquiry count displayed at top

### Message Card Shows
- Sender name (with icon)
- Email address
- Subject line
- Full message text
- Timestamp
- Action buttons

---

## 🔐 LOGOUT

### Safe Logout
Click **"Logout"** button in sidebar
- Your session will be destroyed
- You'll be redirected to login page
- Always logout when done!

---

## 🎨 ADMIN PANEL LAYOUT

```
┌─────────────────────────────────────────┐
│ SIDEBAR          │  MAIN CONTENT AREA   │
│ (Navigation)     │                       │
│ ────────────────────────────────────────│
│ Dashboard        │  Page Content         │
│ Members          │  - Tables             │
│ Gallery          │  - Forms              │
│ Projects         │  - Cards              │
│ News             │  - Statistics         │
│ Messages         │                       │
│                  │                       │
│ [Logout]         │                       │
└─────────────────────────────────────────┘
```

---

## ⚠️ IMPORTANT TIPS

### Before You Start
- [ ] Have backup of database
- [ ] Create clear file names
- [ ] Use descriptive titles
- [ ] Verify all information before submitting

### Best Practices
1. **Images** - Always use high-quality images
2. **Text** - Proofread before publishing
3. **Descriptions** - Be clear and concise
4. **Status** - Keep projects status updated
5. **Backup** - Regularly backup database

### Common Issues
- **Upload fails** - Check file size < 5MB
- **Can't approve** - Refresh the page and try again
- **Lost login** - Clear cookies and login again
- **Images don't show** - Wait a moment for refresh

---

## 🔍 QUICK REFERENCE

### Keyboard Shortcuts
- Alt + F4: Close window
- Ctrl + R: Refresh page
- Tab: Navigate form fields
- Enter: Submit form

### Admin Features
| Feature | Location | Shortcut |
|---------|----------|----------|
| Dashboard | /admin/dashboard.php | Click "Dashboard" |
| Members | /admin/manage-members.php | Click "Members" |
| Gallery | /admin/manage-gallery.php | Click "Gallery" |
| Projects | /admin/manage-projects.php | Click "Projects" |
| News | /admin/manage-news.php | Click "News" |
| Messages | /admin/messages.php | Click "Messages" |
| Logout | /admin/logout.php | Click "Logout" |

---

## 📝 FORM FIELD GUIDE

### Member Registration (View Only)
- Full Name
- Father's Name
- Date of Birth
- Gender
- Mobile Number
- Email
- Address
- ID Proof Type & Number
- Photo

### Project Form (Admin Only)
- **Title** - Mandatory
- **Funding Agency** - Optional but recommended
- **Location** - Optional but recommended
- **Status** - Mandatory (Ongoing/Completed)
- **Image** - Mandatory

### News Form (Admin Only)
- **Title** - Mandatory
- **Content** - Mandatory
- **Image** - Optional

### Gallery Form (Admin Only)
- **Caption** - Mandatory
- **Image** - Mandatory (JPG/PNG/GIF)

---

## 💡 EXAMPLE USAGE

### Adding a Project
```
Title: Water Conservation Project 2024
Funding Agency: NABARD
Location: Haryana Block
Status: Ongoing
Image: project-banner.jpg (1200x800px)
```

### Publishing News
```
Title: Community Water Harvesting Initiative Launched
Content: We are proud to announce the launch of our 
community water harvesting initiative aimed at 
improving water security in rural areas...
Image: community-event.jpg
```

### Uploading Gallery Image
```
Caption: Community members working together - Jan 2024
Image: community-work.jpg (high-quality)
```

---

## 🚨 EMERGENCY PROCEDURES

### Forgotten Password
1. Contact system administrator
2. Password reset requires database access
3. Cannot be reset via email (not configured)

### Database Issues
1. Check database connection in `/config/db.php`
2. Verify MySQL server is running
3. Check credentials are correct

### Image Upload Fails
1. Check file size < 5MB
2. Check file format (JPG/PNG/GIF only)
3. Check upload directory permissions
4. Clear browser cache and try again

---

## 📞 SUPPORT

For technical support, check:
1. **Documentation** - /ADMIN_PANEL_COMPLETE_FIX.md
2. **Verification Report** - /ADMIN_VERIFICATION_COMPLETE.md
3. **Security Guide** - /SECURITY.md

---

## ✅ Checklist Before Going Live

- [ ] Test all login credentials
- [ ] Add at least one member
- [ ] Upload test project
- [ ] Publish test news article
- [ ] Upload test gallery image
- [ ] Test delete functions
- [ ] Test logout functionality
- [ ] Check responsive design
- [ ] Verify all buttons work
- [ ] Review all published content

---

## 🎯 Next Steps

1. **First Login** - Test credentials work
2. **Explore Dashboard** - Familiarize with interface
3. **Add Test Content** - Members, projects, news
4. **Review Content** - Check everything displays correctly
5. **Delete Test Content** - Verify delete works
6. **Go Live** - Start accepting real submissions

---

**Admin Panel is Ready to Use!** 🎉

For detailed technical documentation, see:
- ADMIN_PANEL_COMPLETE_FIX.md
- PROJECT_COMPLETION_SUMMARY.md
