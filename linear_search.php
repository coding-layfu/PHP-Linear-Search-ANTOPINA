<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Linear Search Program</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5e6d3 0%, #e8d4c0 50%, #f0e0d0 100%);
            color: #6d5d4f;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: linear-gradient(145deg, #f9f3ec 0%, #f0e4d7 100%);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 
                0 10px 40px rgba(139, 115, 85, 0.15),
                0 0 0 1px rgba(139, 115, 85, 0.05);
            width: 100%;
            max-width: 550px;
            border: 2px solid #e6d5c3;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            color: #8b7355;
            font-weight: 300;
            font-size: 2em;
            letter-spacing: 1px;
        }

        .array-display {
            background: linear-gradient(135deg, #fff8f0 0%, #fef5eb 100%);
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 25px;
            text-align: center;
            border: 2px solid #e8d8c8;
            box-shadow: 0 4px 15px rgba(139, 115, 85, 0.08);
        }

        .array-display h3 {
            margin-bottom: 12px;
            color: #a08968;
            font-weight: 400;
            font-size: 1.1em;
        }

        .array-items {
            font-family: 'Courier New', monospace;
            font-size: 1.15em;
            color: #7d6b5a;
            line-height: 1.6;
        }

        .search-form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            color: #9b8773;
            font-weight: 500;
            font-size: 0.95em;
        }

        input[type="text"] {
            padding: 14px;
            border: 2px solid #e6d5c3;
            border-radius: 12px;
            background: linear-gradient(135deg, #fffbf7 0%, #fef8f3 100%);
            color: #6d5d4f;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #c9b5a0;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(201, 181, 160, 0.1);
        }

        input[type="text"]::placeholder {
            color: #bfaf9f;
        }

        button {
            padding: 14px;
            background: linear-gradient(135deg, #b39d88 0%, #a08968 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1em;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(160, 137, 104, 0.3);
        }

        button:hover {
            background: linear-gradient(135deg, #a08968 0%, #8b7355 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(160, 137, 104, 0.4);
        }

        button:active {
            transform: translateY(0);
        }

        .result {
            margin-top: 25px;
            padding: 18px;
            border-radius: 12px;
            text-align: center;
            font-weight: 500;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05em;
        }

        .found {
            background: linear-gradient(135deg, #d4e8d4 0%, #c8dfc8 100%);
            color: #4a7c4a;
            border: 2px solid #b8d4b8;
            box-shadow: 0 4px 15px rgba(74, 124, 74, 0.1);
        }

        .not-found {
            background: linear-gradient(135deg, #f5d4d4 0%, #ecc8c8 100%);
            color: #a84848;
            border: 2px solid #e0b8b8;
            box-shadow: 0 4px 15px rgba(168, 72, 72, 0.1);
        }

        .index {
            font-weight: bold;
            color: #6d5d4f;
            background: rgba(255, 255, 255, 0.6);
            padding: 2px 8px;
            border-radius: 6px;
            margin: 0 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Linear Search Algorithm</h1>
        
        <div class="array-display">
            <h3>Current Array:</h3>
            <div class="array-items">
                <?php
                // Create an array of 10 elements
                $numbers = [15, 8, 42, 4, 23, 16, 8, 31, 19, 7];
                echo implode(', ', $numbers);
                ?>
            </div>
        </div>

        <form method="POST" class="search-form">
            <div class="form-group">
                <label for="searchValue">Enter value to search:</label>
                <input type="text" id="searchValue" name="searchValue" 
                       placeholder="Enter a number..." required
                       value="<?php echo isset($_POST['searchValue']) ? htmlspecialchars($_POST['searchValue']) : ''; ?>">
            </div>
            <button type="submit">Search</button>
        </form>

        <div class="result <?php 
            if (isset($_POST['searchValue'])) {
                echo isset($result) && $result !== -1 ? 'found' : 'not-found';
            }
        ?>">
            <?php
            /**
             * Linear Search Algorithm
             * 
             * This function performs a linear search on an array.
             * It iterates through each element one by one until it finds the target.
             * 
             * @param array $array The array to search through
             * @param mixed $target The value to search for
             * @return int The index of the target if found, -1 if not found
             */
            function linearSearch($array, $target) {
                // Iterate through each element in the array
                for ($i = 0; $i < count($array); $i++) {
                    // Check if current element matches the target
                    if ($array[$i] == $target) {
                        return $i; // Return index if found
                    }
                }
                return -1; // Return -1 if not found
            }

            // Process form submission
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['searchValue'])) {
                $searchValue = $_POST['searchValue'];
                $result = linearSearch($numbers, $searchValue);
                
                if ($result !== -1) {
                    echo htmlspecialchars($searchValue) . " found at index <span class='index'>" . $result . "</span>";
                } else {
                    echo htmlspecialchars($searchValue) . " not found in the array";
                }
            }
            ?>
        </div>
    </div>
</body>
</html>