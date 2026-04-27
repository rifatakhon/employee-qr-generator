QR Code Generator for Employee Profiles

This project is a simple PHP-based QR code generator that creates QR codes for employee profile URLs. Each QR code links to a unique employee page based on their ID.

🚀 Features
Generate QR codes for multiple employees
Automatically formats employee IDs (5-digit padding)
Saves QR codes as PNG images
Lightweight and easy to use
Customizable base URL
🛠️ Technologies Used
PHP
phpqrcode
📂 Project Structure
├── qrcodes/            # Generated QR code images
├── phpqrcode/          # QR code library
├── generate.php        # Main script
└── README.md
⚙️ Installation
Clone the repository:
git clone https://github.com/your-username/qr-code-generator.git
cd qr-code-generator
Make sure you have PHP installed:
php -v
Place the phpqrcode library inside the project directory.
▶️ Usage
Open the generate.php file.
Add employee IDs:
$employeeIds = [
    835,
    1093,
    1201
];
Run the script:
php generate.php
Generated QR codes will be saved in the qrcodes/ folder.
🔗 How It Works
Each employee ID is converted into a 5-digit format (e.g., 00835)
A unique URL is created:
https://cityinsurance.com.bd/00835
A QR code is generated for that URL and saved as:
qrcodes/00835.png
🧩 Customization

You can modify:

Base URL
$website = "https://yourdomain.com/";
QR Code Size & Margin
QRcode::png($url, $file, QR_ECLEVEL_L, 6, 1);
📸 Example Output
qrcodes/
├── 00835.png
├── 01093.png
📈 Future Improvements
Bulk upload via CSV
Web interface (UI)
Download as ZIP
Logo inside QR code
Database integration
🤝 Contributing

Pull requests are welcome. For major changes, please open an issue first to discuss what you would like to change.

📄 License

This project is open-source and available under the MIT License.