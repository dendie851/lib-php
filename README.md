
# PHP Utility Classes

Welcome to this repository! This repository contains a collection of PHP classes designed to provide common functionalities and assist in your PHP application development. Each class has a specific focus to simplify the management of various tasks, from image manipulation to pagination and time calculations.

## Table of Contents

* [Class List](#class-list)
    * [1. `image.class.php`](#1-imageclassphp)
    * [2. `split.class.php`](#2-splitclassphp)
    * [3. `waktu.class.php`](#3-waktuclassphp)
* [Contributions](#contributions)
* [License](#license)

## Class List

Below is a list of the available classes in this repository, along with a brief description and usage examples.

### 1. `image.class.php`

The `image` class (Image-D) provides functionality for image manipulation, including resizing images (by percentage or pixels) and creating anti-spam images (captchas).

**General Information:**

* **Lib:** Image-D
* **Version:** 1
* **Date:** 12-01-2007
* **Author:** Dendie
* **License:** Freeware (You are free to use, modify, and distribute)

**Main Methods:**

* `InfoImage($FileImage)`: Gets detailed information about an image file (width, height, MIME type, file size, bits, channels).
* `UkuranImagePersen($FileSumber, $PersenUkuran=1, $FolderSimpan='./', $NamaFile=false)`: Resizes an image based on a percentage of its original size.
    * `$FileSumber`: Path to the source image file.
    * `$PersenUkuran`: Percentage for the new size (e.g., `0.5` for 50%).
    * `$FolderSimpan`: Destination folder to save the resized image. Default: `./`.
    * `$NamaFile`: New file name (without extension). If `false`, the original name will be used.
* `resizeImagePixel($FileSumber, $LebarUkuran, $TinggiUkuran, $FolderSimpan='./', $NamaFile=false)`: Resizes an image based on specified pixel dimensions (width and height).
    * `$FileSumber`: Path to the source image file.
    * `$LebarUkuran`: New image width in pixels.
    * `$TinggiUkuran`: New image height in pixels.
    * `$FolderSimpan`: Destination folder to save the resized image. Default: `./`.
    * `$NamaFile`: New file name (without extension). If `false`, the original name will be used.
* `AntiSpam1($StrKata=false, $WarnaLatar=false, $WarnaStr=false, $LebarImage=false, $TinggiImage=false, $StrPjn=5)`: Creates an anti-spam image (captcha) with a solid color background.
    * `$StrKata`: String of words to display. If `false`, a random string will be generated.
    * `$WarnaLatar`: RGB array for the background color (e.g., `[255, 255, 0]` for yellow). Default: Yellow.
    * `$WarnaStr`: RGB array for the text color (e.g., `[0, 0, 0]` for black). Default: Black.
    * `$LebarImage`: Width of the captcha image. Default: 75px.
    * `$TinggiImage`: Height of the captcha image. Default: 35px.
    * `$StrPjn`: Length of the random string if `$StrKata` is `false`. Default: 5.
* `AntiSpam2($LatarImage, $StrKata=false, $WarnaStr=false, $StrPjn=5)`: Creates an anti-spam image (captcha) with an existing image as the background.
    * `$LatarImage`: Path to the image file to use as background.
    * `$StrKata`: String of words to display. If `false`, a random string will be generated.
    * `$WarnaStr`: RGB array for the text color. Default: Black.
    * `$StrPjn`: Length of the random string if `$StrKata` is `false`. Default: 5.
* `ErrorMsg()`: Displays error messages if an error occurs during class operations.

**Usage Example:**

```php
<?php
require_once 'image.class.php';

$img = new image();

// Get image information
$info = $img->InfoImage('path/to/your/original.jpg');
if ($info) {
    echo "File Name: " . $info['nama'] . "\n";
    echo "Width: " . $info['lebar'] . "px\n";
    echo "Height: " . $info['tinggi'] . "px\n";
    echo "Size: " . $info['ukuran'] . "\n";
} else {
    $img->ErrorMsg();
}

// Resize image to 50%
if ($img->UkuranImagePersen('path/to/your/original.jpg', 0.5, 'output/', 'resized_50_percent')) {
    echo "Image successfully resized to 50%.\n";
} else {
    $img->ErrorMsg();
}

// Resize image to 200x150 pixels
if ($img->resizeImagePixel('path/to/your/original.jpg', 200, 150, 'output/', 'resized_200x150')) {
    echo "Image successfully resized to 200x150 pixels.\n";
} else {
    $img->ErrorMsg();
}

// Create an anti-spam image with a solid background
// To display this, you need to call it directly in the browser or save it to a file
// $captcha_text = $img->AntiSpam1(false, [255, 255, 0], [0, 0, 0], 100, 40, 6);
// echo "Captcha Text: " . $captcha_text;

// Create an anti-spam image with an image background
// $captcha_text_with_bg = $img->AntiSpam2('path/to/your/background.jpg', false, [255, 0, 0], 5);
// echo "Captcha Text (with BG): " . $captcha_text_with_bg;
?>
````

### 2\. `split.class.php`

The `split` class (Split-D) is used to create a pagination system for data. It helps break down long lists of data into more easily navigable pages.

**General Information:**

  * **Lib:** Split-D
  * **Version:** 1.2.1
  * **Date:** 21-03-2006
  * **Author:** Dendie
  * **License:** Freeware (You are free to use, modify, and distribute)

**Main Methods:**

  * `__construct($NamaFile='index.php', $JmlData=100, $MaxData=20, $MaxSplit=9, $CssStyle='')`: Constructor to initialize pagination settings.
      * `$NamaFile`: The name of the PHP file that will display the pagination (e.g., `index.php`).
      * `$JmlData`: The total number of data items to paginate.
      * `$MaxData`: The maximum number of data items per page.
      * `$MaxSplit`: The number of page links to display in one block (e.g., 1 2 3 ... 9).
      * `$CssStyle`: The CSS class name for the pagination links.
  * `splitPage($SplitLanjut, $TambahUrl=array(), $KataBack='Back', $KataNext='Next')`: Generates pagination links (page numbers, "Back" and "Next" buttons).
      * `$SplitLanjut`: The starting page number for the current pagination block (usually taken from a URL parameter).
      * `$TambahUrl`: An array of additional URL strings (e.g., `['category=news']`).
      * `$KataBack`: Text for the "Back" link. Default: 'Back'.
      * `$KataNext`: Text for the "Next" link. Default: 'Next'.
  * `noPage($SplitRecord)`: Calculates the active page number based on `$SplitRecord`.
      * `$SplitRecord`: The starting index of data for the current page (usually taken from a URL parameter).
  * `totalPage()`: Calculates the total number of pages generated from the data.

**Usage Example:**

```php
<?php
require_once 'split.class.php';

// Initialize URL variables (usually from $_GET)
if(!isset($_GET['SplitLanjut'])) {
    $_GET['SplitLanjut'] = 1;
}
if(!isset($_GET['SplitRecord'])) {
    $_GET['SplitRecord'] = 0;
}

// Example: You have 100 data items, want to show 10 items per page,
// and display 5 page links in one block.
$total_data = 100;
$data_per_page = 10;
$number_of_page_links = 5;

$pagination = new split('index.php', $total_data, $data_per_page, $number_of_page_links, 'pagination-link');

echo "Total Pages: " . $pagination->totalPage() . "\n";
echo "Active Page: " . $pagination->noPage($_GET['SplitRecord']) . "\n\n";

echo "Pagination Links:\n";
$pagination->splitPage($_GET['SplitLanjut'], [], '<< Previous', 'Next >>');

// Example usage for database query:
// $sql = "SELECT * FROM your_table LIMIT " . $_GET['SplitRecord'] . ", " . $data_per_page;
?>
```

### 3\. `waktu.class.php`

The `waktu` class (Waktu-D) provides functions for calculating time differences between dates and times, converting time units, and measuring code execution time.

**General Information:**

  * **Library:** Waktu-D
  * **Version:** 2
  * **Date:** 24-10-2006
  * **Author:** Dendie
  * **License:** Freeware (You are free to use, modify, and distribute as long as you wish)
  * **PHP Version:** \>= 5.0.0

**Main Methods:**

  * `SelisihTgl($ArgTglMulai, $ArgTglAkhir)`: Calculates the difference in days between two dates.
      * `$ArgTglMulai`: Start date in `DD-MM-YYYY` format.
      * `$ArgTglAkhir`: End date in `DD-MM-YYYY` format.
      * Returns the number of days as an integer.
  * `SelisihJam($ArgJamMulai, $ArgJamAkhir)`: Calculates the time difference between two times.
      * `$ArgJamMulai`: Start time in `HH:MM:SS` format.
      * `$ArgJamAkhir`: End time in `HH:MM:SS` format.
      * Returns the time difference in `HH:MM:SS` format.
  * `DetikKeJam($ArgDetik)`: Converts total seconds into `HH:MM:SS` format.
      * `$ArgDetik`: Total number of seconds.
  * `HariKeTahunBulan($ArgHari)`: Converts a number of days into a year and month representation.
      * `$ArgHari`: Number of days.
      * Returns a string like "X Years Y Months".
  * `MulaiHitung()`: Starts a timer (used to measure code execution duration).
  * `AkhirHitung()`: Stops the timer and returns the duration in seconds (with microsecond precision).

**Usage Example:**

```php
<?php
require_once 'waktu.class.php';

$time_util = new waktu();

// Calculate date difference
$start_date = '01-01-2025';
$end_date = '15-01-2025';
echo "Difference in days between $start_date and $end_date: " . $time_util->SelisihTgl($start_date, $end_date) . " days.\n"; // Output: 14 days

// Calculate time difference
$start_time = '10:30:00';
$end_time = '11:45:15';
echo "Time difference between $start_time and $end_time: " . $time_util->SelisihJam($start_time, $end_time) . "\n"; // Output: 01:15:15

// Convert seconds to hours, minutes, seconds
$total_seconds = 7265; // 2 hours, 1 minute, 5 seconds
echo "7265 seconds is: " . $time_util->DetikKeJam($total_seconds) . "\n"; // Output: 02:01:05

// Convert days to years and months
$total_days = 730; // approx 2 years
echo "730 days is: " . $time_util->HariKeTahunBulan($total_days) . "\n"; // Output: 2 Tahun 0 Bulan (approx)

// Measure code execution time
$time_util->MulaiHitung();
// Perform some operations to measure
for ($i = 0; $i < 1000000; $i++) {
    $x = $i * $i;
}
echo "Execution time: " . $time_util->AkhirHitung() . " seconds.\n";
?>
```

## Contributions

We welcome contributions\! If you have ideas for new features, bug fixes, or documentation improvements, feel free to create a pull request or open an issue.

## License

This project is licensed under **Freeware**. You are free to use, modify, and distribute this code.

```
```
