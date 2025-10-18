# Facebook Dashboard - Social Media Manager

A modern, responsive Facebook-style dashboard for managing social media content and analytics.

## Features

### 🎨 Modern Facebook-Inspired Design
- Clean, intuitive interface matching Facebook's design language
- Responsive design that works on desktop and mobile
- Smooth animations and hover effects
- Professional color scheme with Facebook's signature blue

### 📊 Dashboard Analytics
- **Page Insights**: Track page views, likes, reach, and engagement rates
- **Post Management**: View recent posts with engagement metrics
- **Quick Stats**: Monitor total posts, scheduled content, and drafts
- **Engagement Charts**: Visualize engagement trends over time

### ✍️ Content Creation
- **Post Creator**: Intuitive interface for creating new posts
- **Media Upload**: Support for photos and videos
- **Scheduling**: Plan and schedule future posts
- **Draft Management**: Save and manage post drafts

### 📱 Responsive Design
- Mobile-first approach
- Collapsible sidebar for mobile devices
- Touch-friendly interface elements
- Optimized for all screen sizes

## Getting Started

### Prerequisites
- PHP 7.4 or higher
- MySQL database
- Web server (Apache/Nginx)

### Installation
1. Clone or download the project files
2. Set up your database connection in `connection.php`
3. Import the required database tables
4. Configure your web server to serve the files
5. Access the application through your browser

### Default Login
- **Username**: admin
- **Password**: admin

## File Structure

```
/workspace/
├── index.php          # Login page
├── dashboard.php      # Main dashboard
├── connection.php     # Database connection
├── logout.php         # Logout functionality
└── README.md         # This file
```

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Bootstrap 4
- **Charts**: Morris.js
- **Icons**: Font Awesome
- **Fonts**: Inter (Google Fonts)

## Customization

### Colors
The dashboard uses CSS custom properties for easy theming:
```css
:root {
  --facebook-blue: #1877f2;
  --facebook-dark-blue: #166fe5;
  --facebook-gray: #f0f2f5;
  --facebook-dark-gray: #65676b;
  --facebook-text: #1c1e21;
}
```

### Adding New Features
1. Create new PHP files for additional functionality
2. Add navigation items to the sidebar
3. Update the database schema as needed
4. Follow the existing code patterns for consistency

## Browser Support

- Chrome 70+
- Firefox 65+
- Safari 12+
- Edge 79+

## License

This project is open source and available under the MIT License.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## Support

For support and questions, please open an issue in the repository or contact the development team.