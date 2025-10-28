
<?php
require_once 'db.php';

// Fetch airport locations
$airport_sql = "SELECT id, airport_name FROM airport_locations";
$airport_result = $conn->query($airport_sql);

// Get airport data with distinct names
// $airport_query = $conn->query("SELECT DISTINCT id, airport_name FROM tbl_airport WHERE status = 1 ORDER BY airport_name");

$airport_query = $conn->query("
    SELECT DISTINCT airport_name
    FROM tbl_airport
    WHERE is_active = 1 AND status = 1
    ORDER BY airport_name ASC
");

// Function to get location suggestions
function getLocationSuggestions($query) {
    global $conn;
    $suggestions = [];
    
    if (empty($query)) {
        // Get popular locations
        $sql = "SELECT id, name FROM locations WHERE is_popular = 1 ORDER BY name LIMIT 10";
    } else {
        // Search locations
        $sql = "SELECT id, name FROM locations WHERE name LIKE '%" . $conn->real_escape_string($query) . "%' ORDER BY name LIMIT 10";
    }
    
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $suggestions[] = $row;
        }
    }
    
    return $suggestions;
}

// Handle AJAX requests for location suggestions
if (isset($_GET['query']) || isset($_GET['type'])) {
    header('Content-Type: application/json');
    
    if (isset($_GET['query'])) {
        $query = $_GET['query'];
        echo json_encode(getLocationSuggestions($query));
    } elseif (isset($_GET['type']) && $_GET['type'] === 'popular') {
        echo json_encode(getLocationSuggestions(''));
    }
    
    exit();
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
/* CSS Styles */
  /* Booking Form Styles */
        .booking-section {
            margin-top: 0;
    position: relative;
    z-index: 5;
    width: 100%;
        }

        .search-property-1 {
         background: rgba(255, 255, 255, 0.95);
    border-radius: 16px;
    box-shadow: var(--shadow);
    padding: 25px;
    backdrop-filter: blur(6px);
    border: 1px solid rgba(255, 255, 255, 0.25);
    width: 100%;
    max-width: 1200px; /* center limit */
    margin: 0 auto; /* center align */
        }

        /* Tab Navigation - Modern Pill Style */
        .nav-tabs {
            border: none;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            background: var(--light);
            border-radius: 50px;
            padding: 5px;
            box-shadow: var(--shadow);
            flex-wrap: wrap;
        }

        .nav-tabs .nav-item {
            margin: 3px;
            flex: 1 0 auto;
            min-width: 100px;
            text-align: center;
        }

        .nav-tabs .nav-link {
            border: none;
            color: black;
            font-weight: 600;
            padding: 10px 15px;
            transition: var(--transition);
            border-radius: 50px;
            position: relative;
            background: transparent;
            font-size: 14px;
            white-space: nowrap;
        }

        .nav-tabs .nav-link:hover {
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
        }

        .nav-tabs .nav-link.active {
            color: black;
            background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 0;
            position: relative;
            padding: 12px !important;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .form-field {
            position: relative;
            width: 100%;
        }

        .form-control {
            height: 48px;
            border-radius: 10px;
            border: 1px solid var(--light-gray);
            padding: 0 15px 0 40px;
            font-size: 15px;
            transition: var(--transition);
            box-shadow: none;
            background-color: var(--white);
            color: var(--dark);
            width: 100%;
            line-height: normal;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(67, 97, 238, 0.15);
            outline: none;
        }

        .form-field .icon {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%);
            color: var(--gray);
            z-index: 2;
            font-size: 16px;
            pointer-events: none;
        }

        /* Location Suggestions */
        .location-suggestions {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: var(--white);
            color: var(--dark);
            z-index: 1000;
            list-style: none;
            padding: 0;
            margin: 5px 0 0 0;
            border: 1px solid var(--light-gray);
            border-radius: 10px;
            max-height: 220px;
            overflow-y: auto;
            display: none;
            box-shadow: var(--shadow);
            animation: fadeIn 0.2s ease-out;
        }

        .location-suggestions li {
            padding: 12px 15px;
            cursor: pointer;
            transition: var(--transition);
            border-bottom: 1px solid var(--light-gray);
            font-size: 14px;
            display: flex;
            align-items: center;
            min-height: 44px;
            box-sizing: border-box;
        }

        .location-suggestions li:last-child {
            border-bottom: none;
        }

        .location-suggestions li:hover {
            background-color: rgba(67, 97, 238, 0.08);
            color: var(--primary);
        }

        .location-suggestions li::before {
            content: "📍";
            margin-right: 10px;
            font-size: 14px;
        }

        /* Submit Button */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            height: 48px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: var(--transition);
            border-radius: 10px;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.2);
            width: 100%;
            cursor: pointer;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="ftco-search d-flex justify-content-center">
                <div class="row" style="background-color: rgba(255, 255, 255, 0.9); padding: 20px; border-radius: 8px;">
                    <div class="col-md-12 nav-link-wrap">
                        <ul class="nav nav-tabs" id="cabTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="oneway-tab" data-bs-toggle="tab"
                                    data-bs-target="#oneway" type="button" role="tab">ONE WAY</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="roundtrip-tab" data-bs-toggle="tab"
                                    data-bs-target="#roundtrip" type="button" role="tab">ROUND TRIP</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="local-tab" data-bs-toggle="tab" data-bs-target="#local"
                                    type="button" role="tab">LOCAL</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="airport-tab" data-bs-toggle="tab" data-bs-target="#airport"
                                    type="button" role="tab">AIRPORT</button>
                            </li>
                        </ul>

            
                    </div>

                    
                    <div class="tab-content mt-4 col-md-12" id="cabTabsContent">
                        <div class="tab-pane fade show active" id="oneway" role="tabpanel" aria-labelledby="oneway-tab">
                            <form onsubmit="event.preventDefault(); searchCabs('oneway')" class="search-property-1">
                                <div class="row no-gutters">
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4 border-0" style="position: relative;">
                                            <label for="from-oneway">FROM LOCATION</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-search"></span></div>

                                                <input type="text" id="from-oneway" class="form-control"
                                                    placeholder="Enter start location"
                                                    oninput="fetchLocationSuggestions(this, 'from-suggestions-oneway')"
                                                    onfocus="showLocationSuggestions('from-suggestions-oneway')"
                                                    autocomplete="off" required data-selected-location-id="">
                                                <ul id="from-suggestions-oneway" class="location-suggestions"></ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Exchange Button for One Way -->
                                    <div class="col-md-auto d-flex align-items-center justify-content-center"
                                        style="padding: 0 5px;">
                                        <button type="button" class="switch-btn"
                                            onclick="switchOneWayLocationsEnhanced()"
                                            style="margin-top: 28px; background: var(--primary); color: white; border: none; border-radius: 50%; width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease;">
                                            <i class="fa fa-exchange" style="font-size: 14px;"></i>
                                        </button>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4 border-0" style="position: relative;">
                                            <label for="to-oneway">TO LOCATION</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-search"></span></div>
                                                <input type="text" id="to-oneway" class="form-control"
                                                    placeholder="Enter destination"
                                                    oninput="fetchLocationSuggestions(this, 'to-suggestions-oneway')"
                                                    onfocus="showLocationSuggestions('to-suggestions-oneway')"
                                                    autocomplete="off" required data-selected-location-id="">
                                                <ul id="to-suggestions-oneway" class="location-suggestions"></ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="pickup_time_oneway">PICKUP TIME</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-clock-o"></span></div>
                                                <select id="pickup_time_oneway" class="form-control"
                                                    data-selected-location-id="">
                                                    <option value="">Select time</option>
                                                    <option value="08:00">8:00 AM</option>
                                                    <option value="08:30">8:30 AM</option>
                                                    <option value="09:00">9:00 AM</option>
                                                    <option value="09:30">9:30 AM</option>
                                                    <option value="10:00">10:00 AM</option>
                                                    <option value="10:30">10:30 AM</option>
                                                    <option value="11:00">11:00 AM</option>
                                                    <option value="11:30">11:30 AM</option>
                                                    <option value="12:00">12:00 PM</option>
                                                    <option value="12:30">12:30 PM</option>
                                                    <option value="13:00">1:00 PM</option>
                                                    <option value="13:30">1:30 PM</option>
                                                    <option value="14:00">2:00 PM</option>
                                                    <option value="14:30">2:30 PM</option>
                                                    <option value="15:00">3:00 PM/option>
                                                    <option value="15:30">3:30 PM</option>
                                                    <option value="16:00">4:00 PM</option>
                                                    <option value="16:30">4:30 PM</option>
                                                    <option value="17:00">5:00 PM</option>
                                                    <option value="17:30">5:30 PM</option>
                                                    <option value="18:00">6:00 PM</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="#">PICKUP DATE</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-calendar"></span></div>
                                                <input type="text" class="form-control checkout_date"
                                                    id="pickup_date_oneway" data-selected-location-id=""
                                                    placeholder="Pickup Date">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group d-flex w-100 border-0">
                                            <div class="search-button-container">
                                                <input type="submit" value="Explore Cabs"
                                                    class="align-self-stretch form-control btn btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="tab-pane fade" id="roundtrip" role="tabpanel" aria-labelledby="roundtrip-tab">
                            <form onsubmit="event.preventDefault(); searchCabs('roundtrip')" class="search-property-1"
                                id="roundtrip-form">
                                <div class="row no-gutters">
                                    <!-- FROM (Outbound start) -->
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4 border-0" style="position: relative;">
                                            <label for="from-roundtrip-1">From Location (Departure)</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-map-marker"></span></div>
                                                <input type="text" id="from-roundtrip-1" name="from_name"
                                                    class="form-control" placeholder="Enter start location"
                                                    oninput="fetchLocationSuggestions(this, 'from-suggestions-roundtrip-1')"
                                                    onfocus="showLocationSuggestions('from-suggestions-roundtrip-1')"
                                                    autocomplete="off" required data-selected-location-id="">
                                                <input type="hidden" id="from-roundtrip-1-id" name="from_id" value="">
                                                <ul id="from-suggestions-roundtrip-1" class="location-suggestions"></ul>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TO (Outbound end) -->
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4 border-0" style="position: relative;">
                                            <label for="to-roundtrip-1">TO LOCATION (Destination)</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-map-marker"></span></div>
                                                <input type="text" id="to-roundtrip-1" name="to_name"
                                                    class="form-control" placeholder="Enter destination"
                                                    oninput="fetchLocationSuggestions(this, 'to-suggestions-roundtrip-1')"
                                                    onfocus="showLocationSuggestions('to-suggestions-roundtrip-1')"
                                                    autocomplete="off" required data-selected-location-id="">
                                                <input type="hidden" id="to-roundtrip-1-id" name="to_id" value="">
                                                <ul id="to-suggestions-roundtrip-1" class="location-suggestions"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Switch button -->
                                <div class="switch-button">
                                    <button type="button" class="switch-btn" onclick="switchRoundTripLocations()">
                                        <i class="fa fa-exchange"></i>
                                    </button>
                                </div>

                                <!-- OUTBOUND STOPS (dynamic) -->
                                <div class="stops-block p-3">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <div class="h6 mb-2">Outbound Stops (between From → To)</div>
                                        <button type="button" class="btn btn-sm btn-outline-secondary"
                                            onclick="addStop('outbound')">+ Add Stop</button>
                                    </div>
                                    <div id="outbound-stops-container" class="stops-container"></div>
                                </div>

                                <!-- RETURN block -->
                                <div class="return-journey-section">
                                    <div class="return-journey-title">Return Journey</div>

                                    <div class="row no-gutters">
                                        <div class="col-md d-flex">
                                            <div class="form-group p-4 border-0" style="position: relative;">
                                                <label for="from-roundtrip-2">FROM LOCATION (Return)</label>
                                                <div class="form-field">
                                                    <div class="icon"><span class="fa fa-map-marker"></span></div>
                                                    <input type="text" id="from-roundtrip-2" name="return_from_name"
                                                        class="form-control" placeholder="Enter start location"
                                                        oninput="fetchLocationSuggestions(this, 'from-suggestions-roundtrip-2')"
                                                        onfocus="showLocationSuggestions('from-suggestions-roundtrip-2')"
                                                        autocomplete="off" required data-selected-location-id="">
                                                    <input type="hidden" id="from-roundtrip-2-id" name="return_from_id"
                                                        value="">
                                                    <ul id="from-suggestions-roundtrip-2" class="location-suggestions">
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md d-flex">
                                            <div class="form-group p-4 border-0" style="position: relative;">
                                                <label for="to-roundtrip-2">TO LOCATION (Return)</label>
                                                <div class="form-field">
                                                    <div class="icon"><span class="fa fa-map-marker"></span></div>
                                                    <input type="text" id="to-roundtrip-2" name="return_to_name"
                                                        class="form-control" placeholder="Enter destination"
                                                        oninput="fetchLocationSuggestions(this, 'to-suggestions-roundtrip-2')"
                                                        onfocus="showLocationSuggestions('to-suggestions-roundtrip-2')"
                                                        autocomplete="off" required data-selected-location-id="">
                                                    <input type="hidden" id="to-roundtrip-2-id" name="return_to_id"
                                                        value="">
                                                    <ul id="to-suggestions-roundtrip-2" class="location-suggestions">
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- RETURN STOPS (dynamic) -->
                                    <div class="stops-block p-3">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="h6 mb-2">Return Stops (between Return From → Return To)</div>
                                            <button type="button" class="btn btn-sm btn-outline-secondary"
                                                onclick="addStop('return')">+ Add Stop</button>
                                        </div>
                                        <div id="return-stops-container" class="stops-container"></div>
                                    </div>
                                </div>

                                <!-- rest of your form (time / dates / submit) -->
                                <div class="row no-gutters">
                                    <!-- pick up time / date fields (unchanged) -->
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="pickup_time_roundtrip">PICKUP TIME</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-clock-o"></span></div>
                                                <select id="pickup_time_roundtrip" class="form-control"
                                                    name="pickup_time">
                                                    <!-- options as before -->
                                                    <option value="">Select time</option>
                                                    <option value="08:00">8:00 AM</option>
                                                    <option value="08:30">8:30 AM</option>
                                                    <option value="09:00">9:00 AM</option>
                                                    <option value="09:30">9:30 AM</option>
                                                    <option value="10:00">10:00 AM</option>
                                                    <option value="10:30">10:30 AM</option>
                                                    <option value="11:00">11:00 AM</option>
                                                    <option value="11:30">11:30 AM</option>
                                                    <option value="12:00">12:00 PM</option>
                                                    <option value="12:30">12:30 PM</option>
                                                    <option value="13:00">1:00 PM</option>
                                                    <option value="13:30">1:30 PM</option>
                                                    <option value="14:00">2:00 PM</option>
                                                    <option value="14:30">2:30 PM</option>
                                                    <option value="15:00">3:00 PM</option>
                                                    <option value="15:30">3:30 PM</option>
                                                    <option value="16:00">4:00 PM</option>
                                                    <option value="16:30">4:30 PM</option>
                                                    <option value="17:00">5:00 PM</option>
                                                    <option value="17:30">5:30 PM</option>
                                                    <option value="18:00">6:00 PM</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- pickup/return dates -->
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="pickup_date_roundtrip">PICK DATE</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-calendar"></span></div>
                                                <input type="text" class="form-control checkout_date"
                                                    id="pickup_date_roundtrip" name="pickup_date"
                                                    placeholder="Pickup Date">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="return_date_roundtrip">RETURN DATE</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-calendar"></span></div>
                                                <input type="text" class="form-control checkout_date"
                                                    id="return_date_roundtrip" name="return_date"
                                                    placeholder="Return Date">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group d-flex w-100 border-0">
                                            <div class="form-field w-100 align-items-center d-flex">
                                                <input type="submit" value="Explore Cabs"
                                                    class="align-self-stretch form-control btn btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>


                        <div class="tab-pane fade" id="local" role="tabpanel" aria-labelledby="local-tab">
                            <form onsubmit="event.preventDefault(); searchLocalCabs()" class="search-property-1">
                                <div class="row no-gutters">
                                    <div class="col-md d-flex">
                                        <div class="form-group p-4 border-0" style="position: relative;">
                                            <label for="city-local">CITY</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-search"></span></div>
                                                <input type="text" id="city-local" class="form-control"
                                                    placeholder="Start typing your city..."
                                                    oninput="fetchLocationSuggestions(this, 'city-suggestions-local')"
                                                    onfocus="showLocationSuggestions('city-suggestions-local')"
                                                    autocomplete="off" required data-selected-location-id="">
                                                <ul id="city-suggestions-local" class="location-suggestions"></ul>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="pickup_time_local">PICKUP TIME</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-clock-o"></span></div>
                                                <select id="pickup_time_local" class="form-control" required>
                                                    <option value="">Select time</option>
                                                    <option value="08:00">8:00 AM</option>
                                                    <option value="08:30">8:30 AM</option>
                                                    <option value="09:00">9:00 AM</option>
                                                    <option value="09:30">9:30 AM</option>
                                                    <option value="10:00">10:00 AM</option>
                                                    <option value="10:30">10:30 AM</option>
                                                    <option value="11:00">11:00 AM</option>
                                                    <option value="11:30">11:30 AM</option>
                                                    <option value="12:00">12:00 PM</option>
                                                    <option value="12:30">12:30 PM</option>
                                                    <option value="13:00">1:00 PM</option>
                                                    <option value="13:30">1:30 PM</option>
                                                    <option value="14:00">2:00 PM</option>
                                                    <option value="14:30">2:30 PM</option>
                                                    <option value="15:00">3:00 PM</option>
                                                    <option value="15:30">3:30 PM</option>
                                                    <option value="16:00">4:00 PM</option>
                                                    <option value="16:30">4:30 PM</option>
                                                    <option value="17:00">5:00 PM</option>
                                                    <option value="17:30">5:30 PM</option>
                                                    <option value="18:00">6:00 PM</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group p-4">
                                            <label for="pickup_date_local">PICKUP DATE</label>
                                            <div class="form-field">
                                                <div class="icon"><span class="fa fa-calendar"></span></div>
                                                <input type="text" class="form-control checkout_date"
                                                    id="pickup_date_local" placeholder="Pickup Date" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md d-flex">
                                        <div class="form-group d-flex w-100 border-0">
                                            <div class="form-field w-100 align-items-center d-flex">
                                                <input type="submit" value="Explore Cabs"
                                                    class="align-self-stretch form-control btn btn-primary">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="tab-pane fade" id="airport" role="tabpanel" aria-labelledby="airport-tab">
    <form onsubmit="event.preventDefault(); searchAirportCabs()" class="search-property-1" id="airport-form">
        
        <div class="row no-gutters">

            <!-- Trip Type -->
            <div class="col-md">
                <div class="form-group border-0">
                    <label for="trip-type-airport">TRIP</label>
                    <div class="form-field">
                        <div class="icon"><span class="fa fa-map-marker"></span></div>
                        <select id="trip-type-airport" class="form-control" name="trip_type" onchange="toggleTripFields()">
                            <option value="pickup">Pickup From Airport</option>
                            <option value="drop">Drop To Airport</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Airport Select -->
            <div id="airport-col" class="col-md">
                <div class="form-group border-0">
                    <label id="airport-label" for="airport-select">PICKUP AIRPORT</label>
                    <div class="form-field">
                        <div class="icon"><span class="fa fa-plane"></span></div>
                        <select id="airport-select" class="form-control" name="airport_id" required>
                            <option value="">Select Airport</option>
                            <?php while ($airport = $airport_query->fetch_assoc()): ?>
                    <option value="<?= $airport['airport_name'] ?>">
                        <?= htmlspecialchars($airport['airport_name']) ?> 
                    </option>
                <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Address -->
            <div id="address-col" class="col-md">
                <div class="form-group border-0" style="position: relative;">
                    <label id="address-label-airport" for="address-airport">DROP ADDRESS</label>
                    <div class="form-field">
                        <div class="icon"><span class="fa fa-search"></span></div>
                        <input type="text" id="address-airport" class="form-control"
                            name="address" placeholder="Enter drop address"
                            oninput="fetchLocationSuggestions(this, 'address-suggestions-airport')"
                            onfocus="showLocationSuggestions('address-suggestions-airport')"
                            autocomplete="off" required>
                        <ul id="address-suggestions-airport" class="location-suggestions"></ul>
                    </div>
                </div>
            </div>

            <!-- Pickup Time -->
            <div class="col-md">
                <div class="form-group">
                    <label for="pickup_time_airport">PICK UP TIME</label>
                    <div class="form-field">
                        <div class="icon"><span class="fa fa-clock-o"></span></div>
                        <select id="pickup_time_airport" class="form-control" name="pickup_time" required>
                            <option value="">Select time</option>
                            <option value="08:00">8:00 AM</option>
                            <option value="08:30">8:30 AM</option>
                            <option value="09:00">9:00 AM</option>
                            <option value="09:30">9:30 AM</option>
                            <option value="10:00">10:00 AM</option>
                            <option value="10:30">10:30 AM</option>
                            <option value="11:00">11:00 AM</option>
                            <option value="11:30">11:30 AM</option>
                            <option value="12:00">12:00 PM</option>
                            <option value="12:30">12:30 PM</option>
                            <option value="13:00">1:00 PM</option>
                            <option value="13:30">1:30 PM</option>
                            <option value="14:00">2:00 PM</option>
                            <option value="14:30">2:30 PM</option>
                            <option value="15:00">3:00 PM</option>
                            <option value="15:30">3:30 PM</option>
                            <option value="16:00">4:00 PM</option>
                            <option value="16:30">4:30 PM</option>
                            <option value="17:00">5:00 PM</option>
                            <option value="17:30">5:30 PM</option>
                            <option value="18:00">6:00 PM</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Pickup Date -->
            <div class="col-md">
                <div class="form-group">
                    <label for="pickup_date_airport">PICK UP DATE</label>
                    <div class="form-field">
                        <div class="icon"><span class="fa fa-calendar"></span></div>
                        <input type="text" class="form-control checkout_date"
                            id="pickup_date_airport" name="pickup_date"
                            placeholder="Pickup Date" required>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-md">
                <div class="form-group d-flex w-100 border-0">
                    <div class="form-field w-100 align-items-center d-flex">
                        <input type="submit" value="Explore Cabs" class="align-self-stretch form-control btn btn-primary">
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- <div class="preloader-overlay" id="preloader">
    <div class="preloader-content">
        <div class="preloader-spinner"></div>
        <img src="images\logo1.jpg" alt="">

    </div>
</div> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
// Function to show suggestions when input is focused
function showLocationSuggestions(suggestionsId) {
    const input = document.getElementById(suggestionsId.replace('-suggestions-', '-'));
    const suggestions = document.getElementById(suggestionsId);

    if (input.value.length === 0) {
        fetchPopularLocations(suggestionsId);
    }
    suggestions.style.display = 'block';
}

// Function to fetch popular locations
function fetchPopularLocations(suggestionsId) {
    fetch('get_locations.php?type=popular')
        .then(response => response.json())
        .then(data => {
            const suggestions = document.getElementById(suggestionsId);
            suggestions.innerHTML = '';

            if (data.length === 0) {
                const li = document.createElement('li');
                li.textContent = 'No popular locations found';
                li.classList.add('no-results');
                suggestions.appendChild(li);
            } else {
                data.forEach(location => {
                    const li = document.createElement('li');
                    li.textContent = location.name;
                    li.dataset.locationId = location.id; // Store ID
                    li.onclick = function() {
                        selectLocation(this, suggestionsId.replace('-suggestions-',
                            '-'), suggestionsId);
                    };
                    suggestions.appendChild(li);
                });
            }
            suggestions.style.display = 'block';
        });
}

// Function to fetch location suggestions
function fetchLocationSuggestions(inputElement, suggestionsId) {
    const query = inputElement.value.trim();
    const suggestions = document.getElementById(suggestionsId);

    if (query.length === 0) {
        fetchPopularLocations(suggestionsId);
        return;
    }

    fetch(`get_locations.php?query=${encodeURIComponent(query)}`)
        .then(response => response.json())
        .then(data => {
            suggestions.innerHTML = '';

            if (data.length === 0) {
                const li = document.createElement('li');
                li.textContent = 'No locations found';
                li.classList.add('no-results');
                suggestions.appendChild(li);
            } else {
                data.forEach(location => {
                    const li = document.createElement('li');
                    li.textContent = location.name;
                    li.dataset.locationId = location.id; // Store ID
                    li.onclick = function() {
                        selectLocation(this, suggestionsId.replace(
                            '-suggestions-', '-'), suggestionsId);
                    };
                    suggestions.appendChild(li);
                });
            }

            suggestions.style.display = 'block';
        });
}

// Function to handle location selection
// function selectLocation(element, inputId, suggestionsId) {
//     const input = document.getElementById(inputId);
//     input.value = element.textContent;
//     input.dataset.selectedLocationId = element.dataset.locationId;
//     document.getElementById(suggestionsId).style.display = 'none';
// }

// Function to switch locations in round trip form
function switchRoundTripLocations() {
    const from1 = document.getElementById('from-roundtrip-1');
    const to1 = document.getElementById('to-roundtrip-1');
    const from2 = document.getElementById('from-roundtrip-2');
    const to2 = document.getElementById('to-roundtrip-2');

    // Store values and IDs
    const from1Value = from1.value;
    const from1Id = from1.dataset.selectedLocationId;
    const to1Value = to1.value;
    const to1Id = to1.dataset.selectedLocationId;

    // Swap the values for the outbound journey
    from1.value = to1Value;
    from1.dataset.selectedLocationId = to1Id;
    to1.value = from1Value;
    to1.dataset.selectedLocationId = from1Id;

    // If return journey is already filled, swap those too
    if (from2.value && to2.value) {
        const from2Value = from2.value;
        const from2Id = from2.dataset.selectedLocationId;
        const to2Value = to2.value;
        const to2Id = to2.dataset.selectedLocationId;

        from2.value = to2Value;
        from2.dataset.selectedLocationId = to2Id;
        to2.value = from2Value;
        to2.dataset.selectedLocationId = from2Id;
    } else {
        // If return journey isn't filled, auto-fill it with the swapped values
        from2.value = to1Value;
        from2.dataset.selectedLocationId = to1Id;
        to2.value = from1Value;
        to2.dataset.selectedLocationId = from1Id;
    }
}

// Main function to handle form submission and redirection
function searchCabs(formType) {
    const preloader = document.getElementById('preloader');
    preloader.classList.add('active');

    let queryParams = `booking_type=${formType}`;
    let isValid = true;

    // Specific form validation and query building
    if (formType === 'oneway') {
        const fromInput = document.getElementById('from-oneway');
        const toInput = document.getElementById('to-oneway');
        const fromLocationId = fromInput.dataset.selectedLocationId;
        const toLocationId = toInput.dataset.selectedLocationId;

        if (!fromLocationId || !toLocationId) {
            alert('Please select valid locations from the suggestions');
            isValid = false;
        } else {
            queryParams += `&from_id=${fromLocationId}&to_id=${toLocationId}`;
        }
        // } else if (formType === 'roundtrip') {
        //     const fromInput1 = document.getElementById('from-roundtrip-1');
        //     const toInput1 = document.getElementById('to-roundtrip-1');
        //     const fromInput2 = document.getElementById('from-roundtrip-2');
        //     const toInput2 = document.getElementById('to-roundtrip-2');
        //     const returnDate = document.getElementById('return_date_roundtrip').value;

        //     const fromLocationId1 = fromInput1.dataset.selectedLocationId;
        //     const toLocationId1 = toInput1.dataset.selectedLocationId;
        //     const fromLocationId2 = fromInput2.dataset.selectedLocationId;
        //     const toLocationId2 = toInput2.dataset.selectedLocationId;

        //     if (!fromLocationId1 || !toLocationId1 || !fromLocationId2 || !toLocationId2) {
        //         alert('Please select valid locations from the suggestions for both journeys');
        //         isValid = false;
        //     } else if (!returnDate) {
        //         alert('Please select a return date');
        //         isValid = false;
        //     } else {
        //         queryParams += `&from_id=${fromLocationId1}&to_id=${toLocationId1}`;
        //         queryParams += `&return_from_id=${fromLocationId2}&return_to_id=${toLocationId2}`;
        //         queryParams += `&returnDate=${encodeURIComponent(returnDate)}`;
        //     }
        // } 
    } else if (formType === 'roundtrip') {
        const fromInput1 = document.getElementById('from-roundtrip-1');
        const toInput1 = document.getElementById('to-roundtrip-1');
        const fromInput2 = document.getElementById('from-roundtrip-2');
        const toInput2 = document.getElementById('to-roundtrip-2');
        const returnDate = document.getElementById('return_date_roundtrip').value;

        const fromLocationId1 = fromInput1.dataset.selectedLocationId;
        const toLocationId1 = toInput1.dataset.selectedLocationId;
        const fromLocationId2 = fromInput2.dataset.selectedLocationId;
        const toLocationId2 = toInput2.dataset.selectedLocationId;

        if (!fromLocationId1 || !toLocationId1 || !fromLocationId2 || !toLocationId2) {
            alert('Please select valid locations from the suggestions for both journeys');
            isValid = false;
        } else if (!returnDate) {
            alert('Please select a return date');
            isValid = false;
        } else {
            queryParams += `&from_id=${fromLocationId1}&to_id=${toLocationId1}`;
            queryParams += `&return_from_id=${fromLocationId2}&return_to_id=${toLocationId2}`;
            queryParams += `&returnDate=${encodeURIComponent(returnDate)}`;

            // 👇 NEW: collect stops
            const outboundStops = gatherStopsFromContainer('outbound-stops-container');
            const returnStops = gatherStopsFromContainer('return-stops-container');

            if (outboundStops.ids.length > 0) {
                queryParams += `&outbound_stops=${encodeURIComponent(outboundStops.ids.join(','))}`;
            }
            if (returnStops.ids.length > 0) {
                queryParams += `&return_stops=${encodeURIComponent(returnStops.ids.join(','))}`;
            }
        }
    } else if (formType === 'local') {
        const cityInput = document.getElementById('city-local');
        const cityId = cityInput.dataset.selectedLocationId;
        const package = document.getElementById('package-local').value;

        if (!cityId) {
            alert('Please select a valid city from the suggestions');
            isValid = false;
        } else if (!package) {
            alert('Please select a package');
            isValid = false;
        } else {
            queryParams += `&city_id=${cityId}&package=${encodeURIComponent(package)}`;
        }
    } else if (formType === 'airport') {
        const tripType = document.getElementById('trip-type-airport').value;
        const airport = document.getElementById('airport-select').value;
        const addressInput = document.getElementById('address-airport');
        const addressId = addressInput.dataset.selectedLocationId;

        if (!airport) {
            alert('Please select an airport');
            isValid = false;
        } else if (!addressId) {
            alert('Please select a valid address from the suggestions');
            isValid = false;
        } else {
            queryParams += `&trip_type=${tripType}&airport=${encodeURIComponent(airport)}&address_id=${addressId}`;
        }
    }

    // Common fields for all forms
    if (isValid) {
        const pickupdate = document.getElementById(`pickup_date_${formType}`)?.value;
        const pickuptime = document.getElementById(`pickup_time_${formType}`)?.value;

        if (!pickupdate) {
            alert('Please select a pickup date');
            isValid = false;
        } else if (!pickuptime) {
            alert('Please select a pickup time');
            isValid = false;
        } else {
            queryParams += `&pickupDate=${encodeURIComponent(pickupdate)}&pickupTime=${encodeURIComponent(pickuptime)}`;
        }
    }

    // If all validation passes, proceed with redirection
    if (isValid) {
        setTimeout(() => {
            window.location.href = `available_cabs.php?${queryParams}`;
        }, 1500);
    } else {
        preloader.classList.remove('active');
    }
}

// Event listeners and initializations on DOM content loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize date pickers for all checkout_date inputs
    flatpickr(".checkout_date", {
        dateFormat: "Y-m-d",
        minDate: "today",
        disableMobile: true
    });

    // Initialize Bootstrap tabs
    var tabElms = document.querySelectorAll('button[data-bs-toggle="tab"]');
    tabElms.forEach(function(tabEl) {
        tabEl.addEventListener('click', function(event) {
            event.preventDefault();
            var tab = new bootstrap.Tab(tabEl);
            tab.show();
        });
    });

    // Update airport form based on trip type
    const tripTypeSelect = document.getElementById('trip-type-airport');
    const addressLabel = document.getElementById('address-label-airport');
    if (tripTypeSelect) {
        tripTypeSelect.addEventListener('change', function() {
            if (this.value === 'pickup') {
                addressLabel.textContent = 'DROP ADDRESS';
                document.getElementById('address-airport').placeholder = 'Enter drop address';
            } else {
                addressLabel.textContent = 'PICKUP ADDRESS';
                document.getElementById('address-airport').placeholder = 'Enter pickup address';
            }
        });
    }

    // Update minDate of return date when pickup date changes
    const pickupDateRoundtrip = document.getElementById('pickup_date_roundtrip');
    const returnDateRoundtrip = document.getElementById('return_date_roundtrip');
    if (pickupDateRoundtrip && returnDateRoundtrip) {
        const returnDatePicker = flatpickr(returnDateRoundtrip, {
            dateFormat: "Y-m-d",
            minDate: "today",
            disableMobile: true
        });

        pickupDateRoundtrip.addEventListener('change', function() {
            if (this.value) {
                returnDatePicker.set('minDate', this.value);

                // If return date is before the new pickup date, clear it
                if (returnDateRoundtrip.value && new Date(returnDateRoundtrip.value) < new Date(this
                        .value)) {
                    returnDateRoundtrip.value = '';
                }
            }
        });
    }

    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.matches('.form-control[type="text"]') && !e.target.closest(
                '.location-suggestions')) {
            document.querySelectorAll('.location-suggestions').forEach(suggestion => {
                suggestion.style.display = 'none';
            });
        }
    });
});

// Function to switch locations in one way form
function switchOneWayLocations() {
    const fromInput = document.getElementById('from-oneway');
    const toInput = document.getElementById('to-oneway');

    // Store values and IDs
    const fromValue = fromInput.value;
    const fromId = fromInput.dataset.selectedLocationId;
    const toValue = toInput.value;
    const toId = toInput.dataset.selectedLocationId;

    // Swap the values
    fromInput.value = toValue;
    fromInput.dataset.selectedLocationId = toId;
    toInput.value = fromValue;
    toInput.dataset.selectedLocationId = fromId;
}
</script>

<script>
// Function to handle local cab search
function searchLocalCabs() {
    const preloader = document.getElementById('preloader');
    preloader.classList.add('active');

    const cityInput = document.getElementById('city-local');
    const cityId = cityInput.dataset.selectedLocationId;
    const pickupDate = document.getElementById('pickup_date_local').value;
    const pickupTime = document.getElementById('pickup_time_local').value;

    let isValid = true;

    if (!cityId) {
        alert('Please select a valid city from the suggestions');
        isValid = false;
    } else if (!pickupDate) {
        alert('Please select a pickup date');
        isValid = false;
    } else if (!pickupTime) {
        alert('Please select a pickup time');
        isValid = false;
    }

    if (isValid) {
        setTimeout(() => {
            window.location.href =
                `local_cabs.php?city_id=${cityId}&pickupDate=${encodeURIComponent(pickupDate)}&pickupTime=${encodeURIComponent(pickupTime)}`;
        }, 1500);
    } else {
        preloader.classList.remove('active');
    }
}
</script>

<script>
// Function to handle local cab search
function searchAirportCabs() {
    const preloader = document.getElementById('preloader');
    preloader.classList.add('active');

    const triptype = document.getElementById('trip-type-airport').value;
    const airport = document.getElementById('airport-select').value;
    const cityInput = document.getElementById('address-airport');
    const cityId = cityInput.dataset.selectedLocationId;
    const pickupDate = document.getElementById('pickup_date_airport').value;
    const pickupTime = document.getElementById('pickup_time_airport').value;

    let isValid = true;

    if (!cityId) {
        alert('Please select a valid city from the suggestions');
        isValid = false;
    } else if (!pickupDate) {
        alert('Please select a pickup date');
        isValid = false;
    } else if (!pickupTime) {
        alert('Please select a pickup time');
        isValid = false;
    }

    if (isValid) {
        setTimeout(() => {
            window.location.href =
                `airportcabs.php?triptype=${triptype}&airport=${airport}&city_id=${cityId}&pickupDate=${encodeURIComponent(pickupDate)}&pickupTime=${encodeURIComponent(pickupTime)}`;
        }, 1500);
    } else {
        preloader.classList.remove('active');
    }
}


</script>

<script>


function selectLocation(element, inputId, suggestionsId) {
    const input = document.getElementById(inputId);
    if (!input) return;

    // Set visible input value
    input.value = element.textContent;
    input.dataset.selectedLocationId = element.dataset.locationId;

    // If this input has a linked hidden input (stop rows), update it too
    const hiddenId = input.dataset.hiddenInputId;
    if (hiddenId) {
        const hiddenInput = document.getElementById(hiddenId);
        if (hiddenInput) {
            hiddenInput.value = element.dataset.locationId;
        }
    }

    // Hide suggestion box
    const suggBox = document.getElementById(suggestionsId);
    if (suggBox) suggBox.style.display = 'none';

    // Debug log
    console.log(`Selected location: ${inputId} = ${element.dataset.locationId}`);
}

// Function to validate if a route exists between two locations
async function validateRoute(fromId, toId) {
    if (!fromId || !toId) return false;

    try {
        const response = await fetch(`validate_route.php?from_id=${fromId}&to_id=${toId}`);
        const data = await response.json();
        return data.exists;
    } catch (error) {
        console.error('Error validating route:', error);
        return false;
    }
}

/* ---- state ---- */
const stopIndexes = {
    outbound: 0,
    return: 0
};

/* ---- create a new stop input row ---- */
function addStop(leg) {
    // leg = 'outbound'  'return'
    const idx = ++stopIndexes[leg];
    const containerId = leg === 'outbound' ? 'outbound-stops-container' : 'return-stops-container';
    const container = document.getElementById(containerId);

    // unique ids
    const textId = `${leg}-stop-${idx}`;
    const hiddenId = `${leg}-stop-${idx}-id`;
    const suggestionsId = `${leg}-stop-suggestions-${idx}`;

    const row = document.createElement('div');
    row.className = 'stop-row d-flex align-items-center mb-2';
    row.dataset.leg = leg;
    row.innerHTML = `
    <div class="form-group mr-2 flex-grow-1" style="position:relative;">
      <label class="mb-1">Stop ${idx}</label>
      <div class="form-field d-flex">
        <input type="text" id="${textId}" name="${leg}_stops_names[]" class="form-control" placeholder="Enter stop ${idx}"
               autocomplete="off" data-selected-location-id="" data-hidden-input-id="${hiddenId}" data-suggestions-id="${suggestionsId}">
        <input type="hidden" id="${hiddenId}" name="${leg}_stops_ids[]" value="">
      </div>
      <ul id="${suggestionsId}" class="location-suggestions"></ul>
    </div>
    <div>
      <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeStop(this)">Remove</button>
    </div>
  `;
    container.appendChild(row);

    // wire up events for new input
    const input = document.getElementById(textId);
    setupStopInput(input);
}

/* ---- remove stop row ---- */
function removeStop(button) {
    const row = button.closest('.stop-row');
    if (row) row.remove();
}



function setupStopInput(input) {
    const suggestionsId = input.getAttribute('data-suggestions-id');
    const hiddenId = input.getAttribute('data-hidden-input-id');

    // Attach fetcher on input
    input.addEventListener('input', function() {
        if (typeof fetchLocationSuggestions === 'function') {
            fetchLocationSuggestions(this, suggestionsId);
        }
    });

    // Show existing suggestions on focus
    input.addEventListener('focus', function() {
        if (typeof showLocationSuggestions === 'function') {
            showLocationSuggestions(suggestionsId);
        }
    });

    // Delegate click on suggestion list
    const ul = document.getElementById(suggestionsId);
    if (!ul) return;

    ul.addEventListener('click', function(e) {
        const li = e.target.closest('li');
        if (!li) return;

        // Suggestions should have: data-location-id + text
        const selectedId = li.dataset.locationId || '';
        const selectedName = li.textContent.trim();

        // Fill the visible input
        input.value = selectedName;

        // Update hidden input
        if (hiddenId) {
            const hiddenInput = document.getElementById(hiddenId);
            if (hiddenInput) {
                hiddenInput.value = selectedId;
            }
        }

        // Also mark dataset (optional)
        input.dataset.selectedLocationId = selectedId;

        // Clear suggestion list for better UX
        ul.innerHTML = '';
        ul.style.display = 'none';
    });
}



function gatherStopsFromContainer(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return {
        names: [],
        ids: []
    };

    const names = [];
    const ids = [];

    container.querySelectorAll('input[type="hidden"]').forEach(hidden => {
        const idVal = hidden.value.trim();
        if (idVal !== "") {
            ids.push(idVal);

            const textInputId = hidden.id.replace('-id', '');
            const textInput = document.getElementById(textInputId);
            if (textInput && textInput.value.trim() !== "") {
                names.push(textInput.value.trim());
            }
        }
    });

    return {
        names,
        ids
    };
}
</script>

<script>
function toggleTripFields() {
    const tripType = document.getElementById("trip-type-airport").value;
    const airportCol = document.getElementById("airport-col");
    const addressCol = document.getElementById("address-col");
    const airportLabel = document.getElementById("airport-label");
    const addressLabel = document.getElementById("address-label-airport");
    const addressInput = document.getElementById("address-airport");

    if (tripType === "pickup") {
        // Pickup From Airport
        airportLabel.textContent = "PICKUP AIRPORT";
        addressLabel.textContent = "DROP ADDRESS";
        addressInput.placeholder = "Enter drop address";

        // Keep Airport column before Address
        airportCol.parentNode.insertBefore(airportCol, addressCol);

    } else {
        // Drop To Airport
        airportLabel.textContent = "DROP AIRPORT";
        addressLabel.textContent = "PICKUP ADDRESS";
        addressInput.placeholder = "Enter pickup address";

        // Move Address column before Airport
        addressCol.parentNode.insertBefore(addressCol, airportCol);
    }
}
</script>
