 
<?php 
include 'db.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (  $_GET['action']=== 'edit')) {
    $is_special = isset($_POST['is_special']) ? 1 : 0;

     // Common variables - with proper validation
    $title = $_POST['title'] ?? '';
    $subtitle = $_POST['subtitle'] ?? '';
    $tour_type = $_POST['tour_type'] ?? '';
    $short_description = $_POST['short_description'] ?? '';
    $overview = $_POST['overview'] ?? '';
    $duration = $_POST['duration'] ?? '';
    $route = $_POST['route'] ?? '';
    $route_description = $_POST['route_description'] ?? '';
    $places_covered = $_POST['places_covered'] ?? '';
    $standard_pickups = $_POST['standard_pickups'] ?? '';
    $premium_pickups = $_POST['premium_pickups'] ?? '';
    $pickup_note = $_POST['pickup_note'] ?? '';
    $itinerary = $_POST['itinerary'] ?? '';
    $includes = $_POST['includes'] ?? '';
    $optional_addons = $_POST['optional_addons'] ?? '';
    $benefits = $_POST['benefits'] ?? '';
    $price_sedan = $_POST['price_sedan'] ?? 0;
    $price_suv = $_POST['price_suv'] ?? 0;
    $price_traveller = $_POST['price_traveller'] ?? 0;
    $original_price = $_POST['original_price'] ?? 0;
    $discounted_price = $_POST['discounted_price'] ?? 0;
    $discounted_price_sedan = $_POST['discounted_price_sedan'] ?? 0;
    $discounted_price_suv = $_POST['discounted_price_suv'] ?? 0;
    $discounted_price_traveller = $_POST['discounted_price_traveller'] ?? 0;
    $contact_number = $_POST['contact_number'] ?? '';
    $whatsapp_number = $_POST['whatsapp_number'] ?? '';
    $website_url = $_POST['website_url'] ?? '';
    $featured_img_path = $_POST['featured_image'] ?? '';
    $status = $_POST['status'] ?? 0;

    if ($_GET['action'] === 'add') {
        // INSERT query updated
        $stmt = $conn->prepare("INSERT INTO tour_packages (
            title, subtitle, tour_type, short_description, overview, duration, route, route_description, 
            places_covered, standard_pickups, premium_pickups, pickup_note, itinerary, includes, 
            optional_addons, benefits, price_sedan, price_suv, price_traveller, original_price, 
            discounted_price, discounted_price_sedan, discounted_price_suv, discounted_price_traveller,
            contact_number, whatsapp_number, website_url, featured_image, status, is_special
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("ssssssssssssssssdddddddsssssii", 
            $title, $subtitle, $tour_type, $short_description, $overview, $duration, 
            $route, $route_description, $places_covered, $standard_pickups, $premium_pickups, 
            $pickup_note, $itinerary, $includes, $optional_addons, $benefits,
            $price_sedan, $price_suv, $price_traveller, $original_price, $discounted_price, 
            $discounted_price_sedan, $discounted_price_suv, $discounted_price_traveller,
            $contact_number, $whatsapp_number, $website_url, $featured_img_path, $status, $is_special);

        if (!$stmt->execute()) {
            echo "Error: " . $stmt->error;
        } else {
            echo "Insert Success";
        }
    }


    if ($_GET['action'] === 'edit') {
        $id = $_GET['id'];

       // UPDATE query updated
        $stmt = $conn->prepare("UPDATE tour_packages SET 
            title = ?, subtitle = ?, tour_type = ?, short_description = ?, overview = ?, duration = ?, 
            route = ?, route_description = ?, places_covered = ?, standard_pickups = ?, premium_pickups = ?, 
            pickup_note = ?, itinerary = ?, includes = ?, optional_addons = ?, benefits = ?,
            price_sedan = ?, price_suv = ?, price_traveller = ?, original_price = ?, discounted_price = ?, 
            discounted_price_sedan = ?, discounted_price_suv = ?, discounted_price_traveller = ?,
            contact_number = ?, whatsapp_number = ?, website_url = ?, featured_image = ?, status = ?, is_special = ?
            WHERE id = ?");

        $stmt->bind_param("ssssssssssssssssdddddddsssssiii",
            $title, $subtitle, $tour_type, $short_description, $overview, $duration, 
            $route, $route_description, $places_covered, $standard_pickups, $premium_pickups, 
            $pickup_note, $itinerary, $includes, $optional_addons, $benefits,
            $price_sedan, $price_suv, $price_traveller, $original_price, $discounted_price, 
            $discounted_price_sedan, $discounted_price_suv, $discounted_price_traveller,
            $contact_number, $whatsapp_number, $website_url, $featured_img_path, $status, $is_special, $id);

        if (!$stmt->execute()) {
            echo "Error: " . $stmt->error;
        } else {
            echo "Update Success | is_special = " . $is_special;
        }
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Packages Admin Panel</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        h1, h2, h3 {
            color: #2c3e50;
        }
        
        /* Navigation */
        .nav {
            background-color: #34495e;
            overflow: hidden;
        }
        
        .nav a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 14px 16px;
            text-decoration: none;
        }
        
        .nav a:hover {
            background-color: #2c3e50;
        }
        
        /* Buttons */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c0392b;
        }
        
        .btn-success {
            background-color: #2ecc71;
            color: white;
        }
        
        .btn-success:hover {
            background-color: #27ae60;
        }
        
        /* Tables */
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            background-color: #34495e;
            color: white;
        }
        
        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        
        .table tr:hover {
            background-color: #e6f7ff;
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        
        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }
        
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
        
        .form-section {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        /* Image Preview */
        .img-preview {
            max-width: 200px;
            max-height: 200px;
            margin: 10px 0;
            display: block;
        }
        
        /* Status Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .badge-active {
            background-color: #2ecc71;
            color: white;
        }
        
        .badge-inactive {
            background-color: #e74c3c;
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
        }

        /* Image Gallery Styles */
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }

        .gallery-image {
            position: relative;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }

        .gallery-image img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            display: block;
        }

        .gallery-image-actions {
            position: absolute;
            top: 5px;
            right: 5px;
        }

        .gallery-image-caption {
            padding: 8px;
            background-color: rgba(0,0,0,0.7);
            color: white;
            font-size: 12px;
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
        }

        .btn-sm {
            padding: 2px 6px;
            font-size: 12px;
        }
    </style>
</head>

<body>
   <div class="nav">
        <a href="?action=list">List Packages</a>
        <a href="?action=add">Add New Package</a>
    </div>
    
    <div class="container">
        <?php
        // Handle actions
        $action = isset($_GET['action']) ? $_GET['action'] : 'list';
        
        // List all packages
        if ($action == 'list') {
            $result = $conn->query("SELECT * FROM tour_packages ORDER BY id DESC");
            
            echo "<h1>Tour Packages</h1>";
            echo "<a href='?action=add' class='btn btn-primary'>Add New Package</a>";
            
            if ($result->num_rows > 0) {
                echo "<div class='table-responsive'>";
                echo "<table class='table'>";
                echo "<thead><tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Duration</th>
                        <th>Price (Sedan)</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr></thead>";
                echo "<tbody>";
                $i=1;
                while ($row = $result->fetch_assoc()) {
                    $status = $row['status'] == 1 ? '<span class="badge badge-active">Active</span>' : '<span class="badge badge-inactive">Inactive</span>';
                    
                    echo "<tr>
                            <td>{$i}</td>
                            <td>{$row['title']}</td>
                            <td>{$row['tour_type']}</td>
                            <td>{$row['duration']}</td>
                            <td>{$row['price_sedan']}</td>
                            <td>{$status}</td>
                            <td>
                                <a href='?action=edit&id={$row['id']}' class='btn btn-primary'>Edit</a>
                                <a href='?action=manage_images&id={$row['id']}' class='btn btn-primary'>Images</a>
                                <a href='?action=delete&id={$row['id']}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this package?\")'>Delete</a>
                            </td>
                        </tr>";
                    $i++;
                }
                
                echo "</tbody>";
                echo "</table>";
                echo "</div>";
            } else {
                echo "<p>No packages found.</p>";
            }
        }
        
        // Add new package
        elseif ($action == 'add') {
            if (isset($_POST['submit'])) {
                $is_special = isset($_POST['is_special']) ? 1 : 0;
                $title = $_POST['title'] ?? '';
                $subtitle = $_POST['subtitle'] ?? '';
                $tour_type = $_POST['tour_type'] ?? '';
                $short_description = $_POST['short_description'] ?? '';
                $overview = $_POST['overview'] ?? '';
                $duration = $_POST['duration'] ?? '';
                $route = $_POST['route'] ?? '';
                $route_description = $_POST['route_description'] ?? '';
                $places_covered = $_POST['places_covered'] ?? '';
                $standard_pickups = $_POST['standard_pickups'] ?? '';
                $premium_pickups = $_POST['premium_pickups'] ?? '';
                $pickup_note = $_POST['pickup_note'] ?? '';
                $itinerary = $_POST['itinerary'] ?? '';
                $includes = $_POST['includes'] ?? '';
                $optional_addons = $_POST['optional_addons'] ?? '';
                $benefits = $_POST['benefits'] ?? '';
                
                $price_sedan = $_POST['price_sedan'] ?? 0;
                $price_suv = $_POST['price_suv'] ?? 0;
                $price_traveller = $_POST['price_traveller'] ?? 0;
                $original_price = $_POST['original_price'] ?? 0;
                $discounted_price = $_POST['discounted_price'] ?? 0;
                $discounted_price_sedan = $_POST['discounted_price_sedan'] ?? 0;
                $discounted_price_suv = $_POST['discounted_price_suv'] ?? 0;
                $discounted_price_traveller = $_POST['discounted_price_traveller'] ?? 0;
                $contact_number = $_POST['contact_number'] ?? '';
                $whatsapp_number = $_POST['whatsapp_number'] ?? '';
                $website_url = $_POST['website_url'] ?? '';
                $status = $_POST['status'] ?? 0;

                // Handle featured image
                $featured_img_path = "";
                if (isset($_POST['image_option'])) {
                    if ($_POST['image_option'] == 'upload' && !empty($_FILES['featured_image']['name'])) {
                        $img_name = time() . '_' . $_FILES['featured_image']['name'];
                        $target = "uploads/gallery/" . $img_name;
                        move_uploaded_file($_FILES['featured_image']['tmp_name'], $target);
                        $featured_img_path = $target;
                    } elseif ($_POST['image_option'] == 'url' && !empty($_POST['featured_image_url'])) {
                        $featured_img_path = $_POST['featured_image_url'];
                    }
                }
                
                $stmt = $conn->prepare("INSERT INTO tour_packages (
                    title, subtitle, tour_type, short_description, overview, duration, route, route_description, 
                    places_covered, standard_pickups, premium_pickups, pickup_note, itinerary, includes, 
                    optional_addons, benefits, price_sedan, price_suv, price_traveller, original_price, 
                    discounted_price, discounted_price_sedan, discounted_price_suv, discounted_price_traveller,
                    contact_number, whatsapp_number, website_url, featured_image, status, is_special
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

                $stmt->bind_param("ssssssssssssssssdddddddsssssii",
                    $title, $subtitle, $tour_type, $short_description, $overview, $duration, $route, $route_description, 
                    $places_covered, $standard_pickups, $premium_pickups, $pickup_note, $itinerary, $includes, 
                    $optional_addons, $benefits, $price_sedan, $price_suv, $price_traveller, $original_price, 
                    $discounted_price, $discounted_price_sedan, $discounted_price_suv, $discounted_price_traveller,
                    $contact_number, $whatsapp_number, $website_url, $featured_img_path, $status, $is_special);

                if ($stmt->execute()) {
                    echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                            Package added successfully! <a href='?action=list'>View all packages</a>
                          </div>";
                } else {
                    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                            Error: " . $stmt->error . "
                          </div>";
                }
            }


            
            echo "<h1>Add New Tour Package</h1>";
            echo "<a href='?action=list' class='btn btn-primary'>Back to List</a>";
            ?>
            <form method="post" enctype="multipart/form-data" class="form-section">
                <h2>Basic Information</h2>
                  <div class="form-group">
  <label><input type="checkbox" name="is_special" value="1"> Mark as Special Tour</label>
</div>


                <div class="form-group">
                    <label for="title">Title*</label>
                    <input type="text" id="title" name="title" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="subtitle">Subtitle</label>
                    <input type="text" id="subtitle" name="subtitle" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="tour_type">Tour Type</label>
                    <input type="text" id="tour_type" name="tour_type" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="overview">Overview</label>
                    <textarea id="overview" name="overview" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="duration">Duration</label>
                    <input type="text" id="duration" name="duration" class="form-control">
                </div>
                
                <h2>Route Information</h2>
                <div class="form-group">
                    <label for="route">Route</label>
                    <textarea id="route" name="route" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="route_description">Route Description</label>
                    <textarea id="route_description" name="route_description" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="places_covered">Places Covered</label>
                    <textarea id="places_covered" name="places_covered" class="form-control"></textarea>
                </div>
                
                <h2>Pickup Information</h2>
                <div class="form-group">
                    <label for="standard_pickups">Standard Pickups</label>
                    <textarea id="standard_pickups" name="standard_pickups" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="premium_pickups">Premium Pickups</label>
                    <textarea id="premium_pickups" name="premium_pickups" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="pickup_note">Pickup Note</label>
                    <textarea id="pickup_note" name="pickup_note" class="form-control"></textarea>
                </div>
                
                <h2>Itinerary & Inclusions</h2>
                <div class="form-group">
                    <label for="itinerary">Itinerary</label>
                    <textarea id="itinerary" name="itinerary" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="includes">Includes</label>
                    <textarea id="includes" name="includes" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="optional_addons">Optional Addons</label>
                    <textarea id="optional_addons" name="optional_addons" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="benefits">Benefits</label>
                    <textarea id="benefits" name="benefits" class="form-control"></textarea>
                </div>
                
                <h2>Pricing</h2>
                <div class="form-group">
                    <label for="price_sedan">Price (Sedan)</label>
                    <input type="number" step="0.01" id="price_sedan" name="price_sedan" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="price_suv">Price (SUV)</label>
                    <input type="number" step="0.01" id="price_suv" name="price_suv" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="price_traveller">Price (Traveller)</label>
                    <input type="number" step="0.01" id="price_traveller" name="price_traveller" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="original_price">Original Price</label>
                    <input type="number" step="0.01" id="original_price" name="original_price" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="discounted_price">Discounted Price</label>
                    <input type="number" step="0.01" id="discounted_price" name="discounted_price" class="form-control">
                </div>
                
                     <div class="form-group">
                    <label for="discounted_price_sedan">Discounted Price Sedan</label>
                    <input type="number" step="0.01" id="discounted_price_sedan" name="discounted_price_sedan" class="form-control" value="<?php echo isset($_POST['discounted_price_sedan']) ? htmlspecialchars($_POST['discounted_price_sedan']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="discounted_price_suv">Discounted Price SUV</label>
                    <input type="number" step="0.01" id="discounted_price_suv" name="discounted_price_suv" class="form-control" value="<?php echo isset($_POST['discounted_price_suv']) ? htmlspecialchars($_POST['discounted_price_suv']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="discounted_price_traveller">Discounted Price Traveller</label>
                    <input type="number" step="0.01" id="discounted_price_traveller" name="discounted_price_traveller" class="form-control" value="<?php echo isset($_POST['discounted_price_traveller']) ? htmlspecialchars($_POST['discounted_price_traveller']) : ''; ?>">
                </div>

                <h2>Contact Information</h2>
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="whatsapp_number">WhatsApp Number</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control">
                </div>
                
                <div class="form-group">
                    <label for="website_url">Website URL</label>
                    <input type="text" id="website_url" name="website_url" class="form-control">
                </div>
                
               <h2>Media & Status</h2>
<div class="form-group">
    <label for="featured_image">Featured Image (Upload or URL)</label>
    <div style="margin-bottom: 10px;">
        <input type="radio" id="upload_option" name="image_option" value="upload" checked> 
        <label for="upload_option" style="display: inline;">Upload Image</label>
        <input type="radio" id="url_option" name="image_option" value="url"> 
        <label for="url_option" style="display: inline;">Provide URL</label>
    </div>

    <div id="upload_section">
        <input type="file" id="featured_image" name="featured_image" class="form-control">
    </div>
    
    <div id="url_section" style="display: none;">
        <input type="text" id="featured_image_url" name="featured_image_url" class="form-control" placeholder="Enter image URL">
    </div>
</div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <input type="submit" name="submit" value="Add Package" class="btn btn-success">
                </div>
            </form>
            <?php
        }
        
        /// Edit package
elseif ($action == 'edit') {
    $id = $_GET['id'];
    
    if (isset($_POST['submit'])) {
        $title = $_POST['title'];
        $subtitle = $_POST['subtitle'];
        $tour_type = $_POST['tour_type'];
        $short_description = $_POST['short_description'];
        $overview = $_POST['overview'];
        $duration = $_POST['duration'];
        $route = $_POST['route'];
        $route_description = $_POST['route_description'];
        $places_covered = $_POST['places_covered'];
        $standard_pickups = $_POST['standard_pickups'];
        $premium_pickups = $_POST['premium_pickups'];
        $pickup_note = $_POST['pickup_note'];
        $itinerary = $_POST['itinerary'];
        $includes = $_POST['includes'];
        $optional_addons = $_POST['optional_addons'];
        $benefits = $_POST['benefits'];
        
        $price_sedan = $_POST['price_sedan'];
        $price_suv = $_POST['price_suv'];
        $price_traveller = $_POST['price_traveller'];
        $original_price = $_POST['original_price'];
        $discounted_price = $_POST['discounted_price'];

        // ✅ new fields
        $discounted_price_sedan = $_POST['discounted_price_sedan'];
        $discounted_price_suv = $_POST['discounted_price_suv'];
        $discounted_price_traveller = $_POST['discounted_price_traveller'];
        // $is_special = isset($_POST['is_special']) ? 1 : 0;

        $contact_number = $_POST['contact_number'];
        $whatsapp_number = $_POST['whatsapp_number'];
        $website_url = $_POST['website_url'];
        $status = $_POST['status'];
        
        // Handle featured image update
        $featured_img_path = $_POST['existing_featured_image'];
        if (isset($_POST['image_option'])) {
            if ($_POST['image_option'] == 'upload' && !empty($_FILES['featured_image']['name'])) {
                // Delete old image if exists
                if (!empty($featured_img_path) && file_exists($featured_img_path)) {
                    unlink($featured_img_path);
                }
                
                $img_name = time() . '_' . $_FILES['featured_image']['name'];
                $target = "uploads/gallery/" . $img_name;
                move_uploaded_file($_FILES['featured_image']['tmp_name'], $target);
                $featured_img_path = $target;
            } elseif ($_POST['image_option'] == 'url' && !empty($_POST['featured_image_url'])) {
                // Delete old image if it was an uploaded file
                if (!empty($featured_img_path) && file_exists($featured_img_path)) {
                    unlink($featured_img_path);
                }
                $featured_img_path = $_POST['featured_image_url'];
            } elseif ($_POST['image_option'] == 'no_change') {
                // Keep the existing image
            }
        }
        
              $stmt = $conn->prepare("UPDATE tour_packages SET 
            title = ?, subtitle = ?, tour_type = ?, short_description = ?, overview = ?, duration = ?, 
            route = ?, route_description = ?, places_covered = ?, standard_pickups = ?, premium_pickups = ?, 
            pickup_note = ?, itinerary = ?, includes = ?, optional_addons = ?, benefits = ?,
            price_sedan = ?, price_suv = ?, price_traveller = ?, original_price = ?, discounted_price = ?, 
            discounted_price_sedan = ?, discounted_price_suv = ?, discounted_price_traveller = ?,
            contact_number = ?, whatsapp_number = ?, website_url = ?, featured_image = ?, status = ?, is_special = ?
            WHERE id = ?");
        
        $stmt->bind_param("ssssssssssssssssdddddddsssssiii",
            $title, $subtitle, $tour_type, $short_description, $overview, $duration, 
            $route, $route_description, $places_covered, $standard_pickups, $premium_pickups, 
            $pickup_note, $itinerary, $includes, $optional_addons, $benefits,
            $price_sedan, $price_suv, $price_traveller, $original_price, $discounted_price, 
            $discounted_price_sedan, $discounted_price_suv, $discounted_price_traveller,
            $contact_number, $whatsapp_number, $website_url, $featured_img_path, $status, $is_special, $id);
        
        if ($stmt->execute()) {
            echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                    Package updated successfully! <a href='?action=list'>View all packages</a>
                  </div>";
        } else {
            echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                    Error: " . $stmt->error . "
                  </div>";
        }
    }


            $result = $conn->query("SELECT * FROM tour_packages WHERE id = $id");
            $package = $result->fetch_assoc();
            
            echo "<h1>Edit Tour Package</h1>";
            echo "<a href='?action=list' class='btn btn-primary'>Back to List</a>";
            echo "<a href='?action=manage_images&id=$id' class='btn btn-primary'>Manage Images</a>";
            ?>
            <form method="post" enctype="multipart/form-data" class="form-section">
                <input type="hidden" name="existing_featured_image" value="<?php echo $package['featured_image']; ?>">
                
                <h2>Basic Information</h2>
               
<div class="form-group">
    <label><input type="checkbox" name="is_special" value="1" <?php echo $package['is_special'] == 1 ? 'checked' : ''; ?>> Mark as Special Tour</label>
</div>

                <div class="form-group">
                    <label for="title">Title*</label>
                    <input type="text" id="title" name="title" class="form-control" value="<?php echo htmlspecialchars($package['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="subtitle">Subtitle</label>
                    <input type="text" id="subtitle" name="subtitle" class="form-control" value="<?php echo htmlspecialchars($package['subtitle']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="tour_type">Tour Type</label>
                    <input type="text" id="tour_type" name="tour_type" class="form-control" value="<?php echo htmlspecialchars($package['tour_type']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" class="form-control"><?php echo htmlspecialchars($package['short_description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="overview">Overview</label>
                    <textarea id="overview" name="overview" class="form-control"><?php echo htmlspecialchars($package['overview']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="duration">Duration</label>
                    <input type="text" id="duration" name="duration" class="form-control" value="<?php echo htmlspecialchars($package['duration']); ?>">
                </div>
                
                <h2>Route Information</h2>
                <div class="form-group">
                    <label for="route">Route</label>
                    <textarea id="route" name="route" class="form-control"><?php echo htmlspecialchars($package['route']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="route_description">Route Description</label>
                    <textarea id="route_description" name="route_description" class="form-control"><?php echo htmlspecialchars($package['route_description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="places_covered">Places Covered</label>
                    <textarea id="places_covered" name="places_covered" class="form-control"><?php echo htmlspecialchars($package['places_covered']); ?></textarea>
                </div>
                
                <h2>Pickup Information</h2>
                <div class="form-group">
                    <label for="standard_pickups">Standard Pickups</label>
                    <textarea id="standard_pickups" name="standard_pickups" class="form-control"><?php echo htmlspecialchars($package['standard_pickups']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="premium_pickups">Premium Pickups</label>
                    <textarea id="premium_pickups" name="premium_pickups" class="form-control"><?php echo htmlspecialchars($package['premium_pickups']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="pickup_note">Pickup Note</label>
                    <textarea id="pickup_note" name="pickup_note" class="form-control"><?php echo htmlspecialchars($package['pickup_note']); ?></textarea>
                </div>
                
                <h2>Itinerary & Inclusions</h2>
                <div class="form-group">
                    <label for="itinerary">Itinerary</label>
                    <textarea id="itinerary" name="itinerary" class="form-control"><?php echo htmlspecialchars($package['itinerary']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="includes">Includes</label>
                    <textarea id="includes" name="includes" class="form-control"><?php echo htmlspecialchars($package['includes']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="optional_addons">Optional Addons</label>
                    <textarea id="optional_addons" name="optional_addons" class="form-control"><?php echo htmlspecialchars($package['optional_addons']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="benefits">Benefits</label>
                    <textarea id="benefits" name="benefits" class="form-control"><?php echo htmlspecialchars($package['benefits']); ?></textarea>
                </div>
                
                <h2>Pricing</h2>
                <div class="form-group">
                    <label for="price_sedan">Price (Sedan)</label>
                    <input type="number" step="0.01" id="price_sedan" name="price_sedan" class="form-control" value="<?php echo $package['price_sedan']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="price_suv">Price (SUV)</label>
                    <input type="number" step="0.01" id="price_suv" name="price_suv" class="form-control" value="<?php echo $package['price_suv']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="price_traveller">Price (Traveller)</label>
                    <input type="number" step="0.01" id="price_traveller" name="price_traveller" class="form-control" value="<?php echo $package['price_traveller']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="original_price">Original Price</label>
                    <input type="number" step="0.01" id="original_price" name="original_price" class="form-control" value="<?php echo $package['original_price']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="discounted_price">Discounted Price</label>
                    <input type="number" step="0.01" id="discounted_price" name="discounted_price" class="form-control" value="<?php echo $package['discounted_price']; ?>">
                </div>
<div class="form-group">
                <label for="discounted_price_sedan">Discounted Price Sedan</label>
                <input type="number" step="0.01" id="discounted_price_sedan" name="discounted_price_sedan" class="form-control" value="<?php echo htmlspecialchars($package['discounted_price_sedan']); ?>">
            </div>
            
            <div class="form-group">
                <label for="discounted_price_suv">Discounted Price SUV</label>
                <input type="number" step="0.01" id="discounted_price_suv" name="discounted_price_suv" class="form-control" value="<?php echo htmlspecialchars($package['discounted_price_suv']); ?>">
            </div>
            
            <div class="form-group">
                <label for="discounted_price_traveller">Discounted Price Traveller</label>
                <input type="number" step="0.01" id="discounted_price_traveller" name="discounted_price_traveller" class="form-control" value="<?php echo htmlspecialchars($package['discounted_price_traveller']); ?>">
            </div>
                
                <h2>Contact Information</h2>
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contact_number" name="contact_number" class="form-control" value="<?php echo htmlspecialchars($package['contact_number']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="whatsapp_number">WhatsApp Number</label>
                    <input type="text" id="whatsapp_number" name="whatsapp_number" class="form-control" value="<?php echo htmlspecialchars($package['whatsapp_number']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="website_url">Website URL</label>
                    <input type="text" id="website_url" name="website_url" class="form-control" value="<?php echo htmlspecialchars($package['website_url']); ?>">
                </div>
                
                <h2>Media & Status</h2>
               <div class="form-group">
    <label for="featured_image">Featured Image (Upload or URL)</label>
    <?php if (!empty($package['featured_image'])): ?>
        <div style="margin-bottom: 10px;">
            <img src="<?php echo $package['featured_image']; ?>" class="img-preview">
        </div>
    <?php endif; ?>
    
    <div style="margin-bottom: 10px;">
        <input type="radio" id="upload_option" name="image_option" value="upload" checked> 
        <label for="upload_option" style="display: inline;">Upload Image</label>
        <input type="radio" id="url_option" name="image_option" value="url"> 
        <label for="url_option" style="display: inline;">Provide URL</label>
        <input type="radio" id="no_change_option" name="image_option" value="no_change"> 
        <label for="no_change_option" style="display: inline;">Keep Current</label>
    </div>
    
    <div id="upload_section">
        <input type="file" id="featured_image" name="featured_image" class="form-control">
    </div>
    
    <div id="url_section" style="display: none;">
        <input type="text" id="featured_image_url" name="featured_image_url" class="form-control" placeholder="Enter image URL">
    </div>
</div>
                
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="1" <?php echo $package['status'] == 1 ? 'selected' : ''; ?>>Active</option>
                        <option value="0" <?php echo $package['status'] == 0 ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <input type="submit" name="submit" value="Update Package" class="btn btn-success">
                </div>
            </form>
            <?php
        }
        
        // Manage images for a package
elseif ($action == 'manage_images') {
    $package_id = $_GET['id'];
    
    // Get and preserve the current package status
    $package_result = $conn->query("SELECT status FROM tour_packages WHERE id = $package_id");
    $package_data = $package_result->fetch_assoc();
    $current_status = isset($current_status) && $current_status !== '' ? intval($current_status) : 1;
    
    // Add new image
    if (isset($_POST['add_image'])) {
        $caption = $_POST['caption'];
        $sort_order = $_POST['sort_order'];
        $image_url = '';
        
        // Handle image upload or URL
        if ($_POST['image_option'] == 'upload' && !empty($_FILES['image']['name'])) {
            $upload_dir = "uploads/gallery/";
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $img_name = time() . '_' . basename($_FILES['image']['name']);
            $target = $upload_dir . $img_name;
            
            // Check if image file is a actual image
            $check = getimagesize($_FILES['image']['tmp_name']);
            if($check !== false) {
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                    $image_url = $target;
                } else {
                    echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                            Sorry, there was an error uploading your file.
                          </div>";
                }
            } else {
                echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                        File is not an image.
                      </div>";
            }
        } elseif ($_POST['image_option'] == 'url' && !empty($_POST['image_url'])) {
            $image_url = $_POST['image_url'];
        }
        
        // Insert into database if we have an image URL
        if (!empty($image_url)) {
            $stmt = $conn->prepare("INSERT INTO package_images (package_id, image_url, caption, sort_order) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("issi", $package_id, $image_url, $caption, $sort_order);
            
            
            if ($stmt->execute()) {
                // Preserve the package status after adding image
                $conn->query("UPDATE tour_packages SET status = $current_status WHERE id = $package_id");
                
                
                echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                        Image added successfully!
                      </div>";
            } else {
                echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                        Error adding image: " . $stmt->error . "
                      </div>";
            }
        }
    }
    
    // Delete image
    if (isset($_GET['delete_image'])) {
        $image_id = $_GET['delete_image'];
        
        // Get image path first
        $result = $conn->query("SELECT image_url FROM package_images WHERE id = $image_id");
        if ($result && $result->num_rows > 0) {
            $image = $result->fetch_assoc();
            
            // Only try to delete file if it's a local file (starts with uploads/)
            if (!empty($image['image_url']) && file_exists($image['image_url']) && strpos($image['image_url'], 'uploads/') === 0) {
                unlink($image['image_url']);
            }
            
            $conn->query("DELETE FROM package_images WHERE id = $image_id");
            
            // Preserve the package status after deleting image
            $conn->query("UPDATE tour_packages SET status = $current_status WHERE id = $package_id");
            
            echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                    Image deleted successfully!
                  </div>";
        }
    }
    
    // Get package details
    $result = $conn->query("SELECT title FROM tour_packages WHERE id = $package_id");
    $package = $result->fetch_assoc();
    
    // Get all images for this package
    $images = $conn->query("SELECT * FROM package_images WHERE package_id = $package_id ORDER BY sort_order, id");
    
    echo "<h1>Manage Images for: " . htmlspecialchars($package['title']) . "</h1>";
    echo "<a href='?action=list' class='btn btn-primary'>Back to List</a>";
    echo "<a href='?action=edit&id=$package_id' class='btn btn-primary'>Edit Package</a>";
    ?>
    
    <div class="form-section">
        <h2>Add New Image</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Image Source</label>
                <div style="margin-bottom: 10px;">
                    <input type="radio" id="upload_option" name="image_option" value="upload" checked> 
                    <label for="upload_option" style="display: inline;">Upload Image</label>
                    <input type="radio" id="url_option" name="image_option" value="url"> 
                    <label for="url_option" style="display: inline;">Provide URL</label>
                </div>
                
                <div id="upload_section">
                    <label for="image">Image File</label>
                    <input type="file" id="image" name="image" class="form-control">
                </div>
                
                <div id="url_section" style="display: none;">
                    <label for="image_url">Image URL</label>
                    <input type="text" id="image_url" name="image_url" class="form-control" placeholder="Enter full image URL (e.g., https://example.com/image.jpg)">
                </div>
            </div>
            
            <div class="form-group">
                <label for="caption">Caption</label>
                <input type="text" id="caption" name="caption" class="form-control" maxlength="255">
            </div>
            
            <div class="form-group">
                <label for="sort_order">Sort Order</label>
                <input type="number" id="sort_order" name="sort_order" class="form-control" value="0" min="0">
            </div>
            
            <div class="form-group">
                <input type="submit" name="add_image" value="Add Image" class="btn btn-success">
            </div>
        </form>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadOption = document.getElementById('upload_option');
        const urlOption = document.getElementById('url_option');
        const uploadSection = document.getElementById('upload_section');
        const urlSection = document.getElementById('url_section');
        
        function toggleSections() {
            if (uploadOption.checked) {
                uploadSection.style.display = 'block';
                urlSection.style.display = 'none';
            } else {
                uploadSection.style.display = 'none';
                urlSection.style.display = 'block';
            }
        }
        
        uploadOption.addEventListener('change', toggleSections);
        urlOption.addEventListener('change', toggleSections);
        
        // Initialize
        toggleSections();
    });
    </script>
    
    <div class="form-section">
        <h2>Image Gallery</h2>
        <?php if ($images->num_rows > 0): ?>
            <div class="image-gallery">
                <?php while ($image = $images->fetch_assoc()): ?>
                    <div class="gallery-image">
                        <img src="<?php echo $image['image_url']; ?>" alt="<?php echo htmlspecialchars($image['caption']); ?>" onerror="this.src='https://via.placeholder.com/200x150?text=Image+Not+Found'">
                        <div class="gallery-image-actions">
                            <a href="?action=manage_images&id=<?php echo $package_id; ?>&delete_image=<?php echo $image['id']; ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this image?')">×</a>
                        </div>
                        <?php if (!empty($image['caption'])): ?>
                            <div class="gallery-image-caption"><?php echo htmlspecialchars($image['caption']); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No images found for this package.</p>
        <?php endif; ?>
    </div>
    <?php
}
  
        // Delete package
        elseif ($action == 'delete') {
            $id = $_GET['id'];
            
            // First, get the featured image path to delete the file
            $result = $conn->query("SELECT featured_image FROM tour_packages WHERE id = $id");
            $package = $result->fetch_assoc();
            
            if (!empty($package['featured_image']) && file_exists($package['featured_image'])) {
                unlink($package['featured_image']);
            }
            
            // Then delete the record from database
            if ($conn->query("DELETE FROM tour_packages WHERE id = $id")) {
                echo "<div style='background-color: #d4edda; color: #155724; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                        Package deleted successfully! <a href='?action=list'>View all packages</a>
                      </div>";
            } else {
                echo "<div style='background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 20px;'>
                        Error deleting package: " . $conn->error . "
                      </div>";
            }
        }
        ?>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const uploadOption = document.getElementById('upload_option');
        const urlOption = document.getElementById('url_option');
        const uploadSection = document.getElementById('upload_section');
        const urlSection = document.getElementById('url_section');
        
        uploadOption.addEventListener('change', function() {
            if (this.checked) {
                uploadSection.style.display = 'block';
                urlSection.style.display = 'none';
            }
        });
        
        urlOption.addEventListener('change', function() {
            if (this.checked) {
                uploadSection.style.display = 'none';
                urlSection.style.display = 'block';
            }
        });
    });
    </script>
</body>
</html>