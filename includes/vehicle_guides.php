<?php
declare(strict_types=1);

/**
 * Route planning guidance for each published vehicle category.
 * Keep this copy category-level: the actual assigned model and equipment are
 * confirmed with each enquiry, so these notes avoid promising unverified specs.
 */
function vehicle_travel_guide(string $category): array
{
    $guides = [
        'sedan' => [
            'summary' => 'A practical category to consider for city rides, airport transfers, and direct journeys with a smaller party.',
            'fit' => 'A sedan can suit travellers who want a straightforward point-to-point ride for a city visit, a Delhi Airport pickup, or an intercity trip. It is often a good starting point for a couple, solo traveller, or compact group.',
            'best_for' => ['City and airport transfers', 'Direct intercity journeys', 'Smaller groups travelling with a manageable amount of luggage'],
            'why' => [
                ['A focused choice', 'A sedan keeps the plan simple when you do not need a larger group vehicle.'],
                ['Useful for transfers', 'Its category is commonly considered for direct pickups and drop-offs between cities, hotels, homes, and airports.'],
                ['Plan around your bags', 'Luggage space varies by model. Share your passenger and bag count so the assigned vehicle can be checked.'],
            ],
            'confirm' => ['The exact model and available seats', 'Boot space for your luggage', 'Pickup timing, route, and final quotation'],
        ],
        'suv' => [
            'summary' => 'A flexible category to consider when your trip needs extra room for passengers or luggage; exact space depends on the model.',
            'fit' => 'An SUV may be a useful option for family travel, longer intercity drives, or routes where you prefer a larger vehicle category. Tell us your route and luggage needs so we can check the right available model.',
            'best_for' => ['Family and outstation journeys', 'Travellers carrying more luggage', 'Routes where you prefer a larger vehicle category'],
            'why' => [
                ['More room to consider', 'SUV models can offer a roomier layout, though the exact seating and luggage space vary.'],
                ['Adaptable trip plans', 'This category can work for airport pickups, day trips, and longer journeys when the assigned vehicle fits your group.'],
                ['Route-aware planning', 'Share road conditions and stops so the team can confirm whether the available model suits the journey.'],
            ],
            'confirm' => ['The exact model, seating, and luggage capacity', 'Route suitability and any planned stops', 'Availability and final quotation'],
        ],
        'tempo traveler' => [
            'summary' => 'A group-travel category that can help keep everyone on one itinerary; confirm the seat count and luggage arrangement for your group.',
            'fit' => 'A Tempo Traveler is worth considering when a group wants to travel together between cities, to an event, or on a multi-stop visit. The available layout and capacity must be matched to your group before confirmation.',
            'best_for' => ['Group and family travel', 'Multi-stop outings and event transport', 'Keeping one group on a shared pickup and route plan'],
            'why' => [
                ['One shared itinerary', 'A group vehicle can make coordinating pickups and stops easier when the assigned capacity fits.'],
                ['Space can be planned', 'Passenger and luggage needs both matter; share a count for each so the layout can be checked.'],
                ['Stops stay organised', 'Send your full route and timing so pickup order and intermediate stops can be discussed in advance.'],
            ],
            'confirm' => ['The exact seat layout and passenger capacity', 'Luggage space for the whole group', 'Accessibility needs, route, and stop schedule'],
        ],
        'hybrid' => [
            'summary' => 'For travellers specifically requesting a hybrid vehicle; ask which model is available for your dates and route.',
            'fit' => 'Choose this category if a hybrid powertrain is important to your trip. Availability is model-dependent, so YourRide should confirm the exact vehicle, passenger space, and whether it suits your planned route.',
            'best_for' => ['Travellers requesting a hybrid vehicle', 'City and intercity trips after route checks', 'Customers who want the assigned model confirmed before booking'],
            'why' => [
                ['Powertrain preference', 'The category helps you communicate that you are looking specifically for a hybrid vehicle.'],
                ['Model confirmed first', 'Hybrid systems differ by vehicle. Ask for the actual model and operating details for your booking.'],
                ['Route checked together', 'Share trip distance and stops so availability and suitability can be discussed for your dates.'],
            ],
            'confirm' => ['The exact hybrid model and availability', 'Passenger and luggage capacity', 'Route suitability, operating details, and quotation'],
        ],
        'electric' => [
            'summary' => 'For travellers requesting an electric vehicle; confirm the actual model, usable range, and charging plan before choosing a route.',
            'fit' => 'An electric vehicle may fit a trip when the assigned model and charging access work for the route and schedule. Share all planned stops and allow the team to verify the vehicle-specific range and charging options.',
            'best_for' => ['Travellers requesting an electric vehicle', 'Routes that can be planned around verified charging access', 'Trips where the assigned vehicle details are confirmed in advance'],
            'why' => [
                ['Clear vehicle preference', 'This category tells the team that an electric vehicle is a key part of your request.'],
                ['Charging planned upfront', 'Charging access and time depend on the exact vehicle and route; discuss them before confirming.'],
                ['Details matter', 'Usable range can vary with conditions and vehicle use, so rely on the assigned model details for your plan.'],
            ],
            'confirm' => ['The exact model and expected usable range', 'Charging locations and time along your route', 'Passenger space, luggage, and trip timing'],
        ],
        'luxury' => [
            'summary' => 'A premium-vehicle request for occasions and journeys where the specific model, cabin specification, and service details matter.',
            'fit' => 'Choose this category when you would like YourRide to check premium-class availability for a special occasion, business journey, airport transfer, or private trip. Ask for the exact model and included features before confirming.',
            'best_for' => ['Special occasions and business travel', 'Airport and private transfers', 'Travellers who want the assigned vehicle details confirmed in advance'],
            'why' => [
                ['A considered booking', 'The vehicle can be matched to your event and itinerary once availability is checked.'],
                ['Features confirmed clearly', 'Premium models and trim levels vary; request details of the actual vehicle offered.'],
                ['Quotation before confirmation', 'Pricing depends on the assigned vehicle, dates, route, and requested service.'],
            ],
            'confirm' => ['The exact make, model, and cabin specification', 'Included service details and any event requirements', 'Availability, route, and final quotation'],
        ],
    ];

    return $guides[strtolower(trim($category))] ?? [
        'summary' => 'Share your route and group details so YourRide can confirm whether this vehicle category is available and suitable.',
        'fit' => 'The right choice depends on your passenger count, luggage, route, dates, and the exact vehicle available. YourRide can confirm these details with you before booking.',
        'best_for' => ['A trip matched to the available vehicle', 'A route and schedule discussed in advance', 'A quotation based on confirmed journey details'],
        'why' => [
            ['Matched to your trip', 'Your pickup, destination, dates, and passenger count help the team assess this option.'],
            ['Details checked upfront', 'The exact model, layout, and availability can be confirmed before you decide.'],
            ['A clear enquiry', 'Send your luggage and stop requirements with the route for a more useful response.'],
        ],
        'confirm' => ['Exact model, passenger capacity, and luggage space', 'Route and timing suitability', 'Availability and final quotation'],
    ];
}
