# Portfolio Website

This project is a portfolio website designed to showcase artwork. It allows users to upload images, view a gallery of uploaded images, and manage their artwork in a user-friendly interface.

## Project Structure

```
portfolio-website
├── public
│   ├── index.php          # Main entry point for the application
│   ├── gallery.php        # Displays the gallery of uploaded images
│   ├── upload.php         # Form for users to upload new images
│   ├── image.php          # Retrieves and displays a specific image
│   ├── style.css          # CSS styles for the portfolio website
│   └── uploads            # Directory for storing uploaded images
├── src
│   ├── config.php         # Database configuration settings
│   ├── controllers
│   │   ├── GalleryController.php  # Manages gallery logic
│   │   └── UploadController.php   # Handles image uploads
│   ├── models
│   │   └── Image.php      # Represents image data and database interaction
│   └── views
│       ├── header.php     # HTML header section
│       ├── footer.php     # HTML footer section
│       ├── gallery_view.php # Layout for the gallery view
│       └── upload_view.php  # Layout for the upload view
├── sql
│   └── schema.sql         # SQL schema for database tables
├── scripts
│   └── migrate.php        # Runs database migrations
├── composer.json          # Composer configuration file
├── .env                   # Environment variables
└── README.md              # Project documentation
```

## Setup Instructions

1. **Clone the Repository**
   ```bash
   git clone <repository-url>
   cd portfolio-website
   ```

2. **Install Dependencies**
   Make sure you have Composer installed. Run the following command to install the required dependencies:
   ```bash
   composer install
   ```

3. **Configure Environment Variables**
   Rename the `.env.example` file to `.env` and update the database credentials and other settings as necessary.

4. **Set Up the Database**
   Import the SQL schema located in the `sql/schema.sql` file into your database.

5. **Run Migrations**
   Execute the migration script to set up the initial database structure:
   ```bash
   php scripts/migrate.php
   ```

6. **Start the Application**
   You can run the application using a local server (like XAMPP) and navigate to `http://localhost/portfolio-website/public/index.php`.

## Usage

- **Upload Images:** Navigate to the upload page to submit new artwork.
- **View Gallery:** Access the gallery page to see all uploaded images.
- **Image Display:** Click on any image in the gallery to view it in full size.

## Contributing

Contributions are welcome! Please submit a pull request or open an issue for any enhancements or bug fixes.

## License

This project is licensed under the MIT License.