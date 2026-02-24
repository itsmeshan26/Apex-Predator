/**
 * MaintenanceCalculator (Comprehensive Version)
 *
 * This program accepts:
 * 1. Car Model (String, e.g., "Honda Civic")
 * 2. Vehicle Year (int, e.g., 2018)
 * 3. Mileage (int, e.g., 50000)
 *
 * It outputs a detailed maintenance schedule based on specific mileage intervals
 * and customizes part recommendations based on the vehicle make.
 */
public class MaintenanceCalculator {

    public static void main(String[] args) {
        // Validation: Ensure 3 arguments are passed
        if (args.length != 3) {
            System.out.println("Error: Invalid input. Please provide Model, Year, and Mileage.");
            return;
        }

        try {
            String model = args[0];
            int year = Integer.parseInt(args[1]);
            int mileage = Integer.parseInt(args[2]);

            // 1. Determine Brand for Genuine Parts
            String brandPartPrefix = "Genuine"; // Default
            String modelLower = model.toLowerCase();

            if (modelLower.contains("honda")) {
                brandPartPrefix = "Honda Genuine";
            } else if (modelLower.contains("toyota")) {
                brandPartPrefix = "Toyota Genuine";
            } else if (modelLower.contains("nissan")) {
                brandPartPrefix = "Nissan Genuine";
            } else if (modelLower.contains("bmw")) {
                brandPartPrefix = "BMW Original";
            } else if (modelLower.contains("mercedes") || modelLower.contains("benz")) {
                brandPartPrefix = "Mercedes-Benz Genuine";
            } else if (modelLower.contains("proton")) {
                brandPartPrefix = "Proton Genuine";
            } else if (modelLower.contains("perodua")) {
                brandPartPrefix = "Perodua Genuine";
            }

            // 2. Determine Services based on Mileage Intervals
            StringBuilder services = new StringBuilder();

            if (mileage >= 0 && mileage <= 10000) {
                services.append("First Service / New Car Inspection:\n");
                services.append(brandPartPrefix + " Engine Oil Change,");
                services.append(brandPartPrefix + " Oil Filter Replacement,");
                services.append("General Visual Inspection (hoses, leaks, belts),");
                services.append("Tyre Pressure & Condition Check,");
                services.append("Brake Pad & Disc Inspection,");
                services.append("Fluid Level Check (Coolant, Brake, Washer),");
                services.append("Underbody Inspection,");
                services.append("Battery Terminal Inspection,");
                services.append("ECU Scan (if applicable)");
            } 
            else if (mileage > 10000 && mileage <= 20000) {
                services.append("20,000 km Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append("Air Filter Inspection/Cleaning,");
                services.append("Tyre Rotation (Front <-> Rear),");
                services.append("Brake Pad Thickness Inspection,");
                services.append("Battery Health Check,");
                services.append("Wheel Alignment & Balancing (recommended),");
                services.append("Drive Belt Inspection");
            }
            else if (mileage > 20000 && mileage <= 30000) {
                services.append("30,000 km Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Air Filter Replacement,");
                services.append(brandPartPrefix + " Cabin Air Filter Replacement,");
                services.append("Brake Cleaning & Lubrication,");
                services.append("Wheel Alignment & Balancing,");
                services.append("Fuel Lines Inspection,");
                services.append("Exhaust Mounting Inspection");
            }
            else if (mileage > 30000 && mileage <= 40000) {
                services.append("40,000 km Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Transmission Fluid Inspection,");
                services.append("Brake Fluid Moisture Check,");
                services.append(brandPartPrefix + " Spark Plug Inspection,");
                services.append("Fuel Injector Pattern Inspection,");
                services.append("Suspension Inspection (Bushings, Links),");
                services.append("Steering Rack Inspection");
            }
            else if (mileage > 40000 && mileage <= 50000) {
                services.append("50,000 km Major Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Brake Fluid Replacement,");
                services.append(brandPartPrefix + " Transmission Fluid Replacement (CVT/AT/MT),");
                services.append(brandPartPrefix + " Air Filter Replacement,");
                services.append(brandPartPrefix + " Cabin Filter Replacement,");
                services.append("Throttle Body Cleaning,");
                services.append("Cooling System Inspection (Radiator, Hoses),");
                services.append("Thermostat Inspection");
            }
            else if (mileage > 50000 && mileage <= 60000) {
                services.append("60,000 km Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Spark Plug Replacement (Standard),");
                services.append("Ignition Coil Boots Inspection,");
                services.append(brandPartPrefix + " Fuel Filter Replacement (if external),");
                services.append("Brake Pad Replacement (Check wear),");
                services.append("Tyre Sidewall Inspection,");
                services.append("Engine Mount Inspection,");
                services.append("Wheel Bearing Noise Inspection");
            }
            else if (mileage > 60000 && mileage <= 70000) {
                services.append("70,000 km Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Air Filter Replacement,");
                services.append(brandPartPrefix + " Cabin Filter Replacement,");
                services.append("Suspension Bushing Inspection,");
                services.append("Stabilizer Link Inspection,");
                services.append("Driveshaft Boot & CV Joint Inspection,");
                services.append(brandPartPrefix + " Power Steering Fluid Check,");
                services.append("Alignment Check");
            }
            else if (mileage > 70000 && mileage <= 80000) {
                services.append("80,000 km Cooling & Fluid Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Coolant Replacement & Radiator Flush,");
                services.append("Transmission Fluid Inspection (2nd Cycle),");
                services.append("Brake Disc Runout Inspection,");
                services.append("Oxygen Sensor Inspection,");
                services.append("Exhaust System Leak Check,");
                services.append("Catalytic Converter Check,");
                services.append("Cooling Fan Test");
            }
            else if (mileage > 80000 && mileage <= 90000) {
                services.append("90,000 km Ignition Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Spark Plug Replacement (Iridium),");
                services.append("Ignition Coil Performance Test,");
                services.append("Timing Belt Inspection (if belt-driven),");
                services.append("Water Pump Inspection,");
                services.append("Pulley & Tensioner Inspection,");
                services.append("Engine Mount Inspection (Check for wear),");
                services.append("Fuel Injector Cleaning");
            }
            else if (mileage > 90000 && mileage <= 100000) {
                services.append("100,000 km Major Timing Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append(brandPartPrefix + " Timing Belt Replacement (Critical),");
                services.append(brandPartPrefix + " Water Pump Replacement,");
                services.append("Tensioner & Idler Pulley Replacement,");
                services.append(brandPartPrefix + " Transmission Fluid Replacement,");
                services.append(brandPartPrefix + " Brake Pads Replacement,");
                services.append("Brake Disc Skimming/Replacement,");
                services.append("ABS Sensor Inspection,");
                services.append("Wheel Alignment");
            }
            else if (mileage > 100000 && mileage <= 120000) {
                services.append("120,000 km Suspension Service:\n");
                services.append(brandPartPrefix + " Engine Oil,");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append("Full Suspension Inspection,");
                services.append("Shock Absorber Replacement (Likely),");
                services.append("Suspension Bushing Replacement,");
                services.append("Steering Rack Inspection,");
                services.append("Tie Rod End Replacement,");
                services.append("Wheel Bearing Replacement (if noisy),");
                services.append(brandPartPrefix + " Battery Replacement");
            }
            else if (mileage > 120000 && mileage <= 150000) {
                services.append("150,000 km Drivetrain Service:\n");
                services.append(brandPartPrefix + " Engine Oil (Shorter Interval),");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append("Major Service Inspection,");
                services.append("Fuel Injector Ultrasonic Cleaning,");
                services.append("Throttle Body & Intake Cleaning,");
                services.append("Engine Mount Replacement,");
                services.append("Clutch Inspection/Replacement (Manual),");
                services.append("CVT Steel Belt Inspection (Automatic),");
                services.append("Differential Fluid Replacement");
            }
            else {
                services.append("High Mileage (>150,000 km) Maintenance:\n");
                services.append(brandPartPrefix + " Engine Oil (Strict Intervals),");
                services.append(brandPartPrefix + " Oil Filter,");
                services.append("Engine Compression Test,");
                services.append("Leak-down Test,");
                services.append("Gearbox Health Inspection,");
                services.append("Cooling System Overhaul (Radiator, Hoses, Thermostat),");
                services.append("Rubber Hose & Vacuum Line Replacement,");
                services.append("Sensor Inspection (O2, MAP, MAF, Crank),");
                services.append("Preventive Maintenance Planning");
            }

            // Output the result in a format PHP can read (Title on line 1, comma-separated list on line 2)
            // We split by newline to separate the title from the list
            String[] parts = services.toString().split("\n");
            
            if (parts.length >= 2) {
                System.out.println(parts[0]); // Title
                System.out.println(parts[1]); // List
            } else {
                 // Fallback if no title found
                System.out.println("Maintenance Recommendation:");
                System.out.println(services.toString());
            }

        } catch (NumberFormatException e) {
            System.out.println("Error: Invalid number format. Please ensure Year and Mileage are numbers.");
        } catch (Exception e) {
            System.out.println("Error: An unexpected error occurred.");
        }
    }
}