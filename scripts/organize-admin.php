<?php

// One-time helper. Puts each admin screen in a sidebar group with an icon and an order.
// Run from the project folder:  php scripts/organize-admin.php
// Safe to run again.

$map = [
    'Bookings/BookingResource.php'               => ['Reservations', 'OutlinedCalendarDays', 1],
    'Rooms/RoomResource.php'                     => ['Reservations', 'OutlinedHomeModern', 2],
    'Reviews/ReviewResource.php'                 => ['Guests', 'OutlinedStar', 1],
    'Enquiries/EnquiryResource.php'              => ['Guests', 'OutlinedChatBubbleLeftRight', 2],
    'Promotions/PromotionResource.php'           => ['Website', 'OutlinedMegaphone', 1],
    'GalleryImages/GalleryImageResource.php'     => ['Website', 'OutlinedPhoto', 2],
    'Destinations/DestinationResource.php'       => ['Website', 'OutlinedMapPin', 3],
    'Clients/ClientResource.php'                 => ['Website', 'OutlinedBuildingOffice', 4],
    'Channels/ChannelResource.php'               => ['Website', 'OutlinedGlobeAlt', 5],
    'PaymentSettings/PaymentSettingResource.php' => ['Settings', 'OutlinedCreditCard', 1],
];

$base = __DIR__.'/../app/Filament/Resources/';

foreach ($map as $file => [$group, $icon, $sort]) {
    $path = $base.$file;
    if (! is_file($path)) { echo "Skipped (not found): $file\n"; continue; }

    $s = file_get_contents($path);

    // Remove any navigation settings already in the file.
    $s = preg_replace('/^[ \t]*protected static [^\n$]*\$navigation(Icon|Group|Sort)\b[^;]*;\R/m', '', $s);

    $props = "\n    protected static string|UnitEnum|null \$navigationGroup = '$group';\n"
           . "    protected static string|BackedEnum|null \$navigationIcon = Heroicon::$icon;\n"
           . "    protected static ?int \$navigationSort = $sort;\n";

    $s = preg_replace_callback('/protected static \?string \$model = [^;]+;\R/', fn ($m) => $m[0].$props, $s, 1, $count);
    if (! $count) { echo "Could not patch: $file\n"; continue; }

    foreach (['BackedEnum', 'UnitEnum', 'Filament\Support\Icons\Heroicon'] as $use) {
        if (! preg_match('/^use '.preg_quote($use, '/').';/m', $s)) {
            $s = preg_replace_callback('/^namespace [^;]+;\R/m', fn ($m) => $m[0]."\nuse $use;", $s, 1);
        }
    }

    // The payment settings are one record, so nobody should be able to add a second.
    if (str_contains($file, 'PaymentSetting') && ! str_contains($s, 'function canCreate')) {
        $s = preg_replace_callback('/\}\s*$/', fn () => "\n    public static function canCreate(): bool\n    {\n        return false;\n    }\n}\n", $s, 1);
    }

    file_put_contents($path, $s);
    echo "Done: $file\n";
}