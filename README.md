# AI-Powered Hotel Booking System

An intelligent hotel booking platform that leverages artificial intelligence to provide seamless booking experiences and automated customer service.

## 🚀 Features

- **AI-Powered Booking**: Natural language processing for intuitive hotel searches
- **Smart Recommendations**: Personalized room suggestions based on user preferences
- **Automated Customer Service**: AI chatbot for instant support
- **Multi-Payment Integration**: Support for PayPal and Stripe
- **Real-time Availability**: Live room status updates
- **Admin Dashboard**: Comprehensive management interface
- **Responsive Design**: Mobile-friendly interface

## 🏗️ System Architecture

### Three-Tier Architecture
- **Frontend**: Blade templates with Bootstrap and JavaScript
- **Backend**: Laravel 9.x with RESTful APIs
- **Database**: MySQL with Eloquent ORM

### AI Integration
- **OpenAI GPT**: Natural language understanding
- **Google Gemini**: Alternative AI processing
- **Custom NLP**: Booking query parsing

## 🛠️ Technology Stack

### Backend
- **Framework**: Laravel 9.x
- **Language**: PHP 8.0+
- **Database**: MySQL
- **Authentication**: Laravel Sanctum
- **Queue**: Redis

### Frontend
- **Templates**: Blade
- **CSS**: Bootstrap 5
- **JavaScript**: Vanilla JS
- **Icons**: Font Awesome

### External Services
- **AI**: OpenAI API, Google Generative AI
- **Payments**: PayPal, Stripe
- **Email**: SMTP integration

## 📋 Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Redis (for queues)
- Composer
- Node.js & NPM

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/yourusername/hotel-booking.git
   cd hotel-booking
   ```

2. **Install dependencies**
   ```bash
   composer install
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Build assets**
   ```bash
   npm run dev
   ```

6. **Start the server**
   ```bash
   php artisan serve
   ```

## 🔧 Configuration

### Environment Variables
Configure the following in your `.env` file:

```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hotel_booking
DB_USERNAME=your_username
DB_PASSWORD=your_password

# AI Services
OPENAI_API_KEY=your_openai_key
GOOGLE_API_KEY=your_google_key

# Payment Gateways
PAYPAL_CLIENT_ID=your_paypal_client_id
PAYPAL_CLIENT_SECRET=your_paypal_secret
STRIPE_KEY=your_stripe_key
STRIPE_SECRET=your_stripe_secret
```

## 📁 Project Structure

```
hotel-booking/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/
│   │   └── ...
│   ├── Models/
│   ├── Services/
│   └── ...
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
├── routes/
│   ├── api.php
│   ├── web.php
│   └── admin.php
├── tests/
└── public/
```

## 🔌 API Endpoints

### AI Booking API
- `POST /api/ai-booking/parse` - Parse booking queries
- `POST /api/ai-booking/check-availability` - Check room availability
- `POST /api/ai-booking/process` - Process booking request
- `POST /api/ai-booking/confirm` - Generate booking confirmation
- `POST /api/ai-booking/customer-service` - Customer service chat

## 🧪 Testing

Run the test suite:

```bash
php artisan test
```

## 📝 Documentation

- [API Documentation](docs/api.md)
- [System Architecture](docs/architecture.md)
- [Deployment Guide](docs/deployment.md)

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 📞 Support

For support and questions:
- Create an issue on GitHub
- Email: support@hotelbooking.com
- Documentation: [Wiki](https://github.com/yourusername/hotel-booking/wiki)

## 🔄 Version History

- **v1.0.0** - Initial release with basic booking functionality
- **v1.1.0** - AI integration and smart recommendations
- **v1.2.0** - Multi-payment gateway support
- **v2.0.0** - Complete admin dashboard and analytics

## 🌟 Acknowledgments

- [Laravel](https://laravel.com) - The PHP framework
- [OpenAI](https://openai.com) - AI API services
- [Bootstrap](https://getbootstrap.com) - CSS framework
- [Font Awesome](https://fontawesome.com) - Icon library

---

**Built with ❤️ for the hospitality industry**
