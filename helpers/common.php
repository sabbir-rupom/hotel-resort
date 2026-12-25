<?php

use App\Lib\Captcha;
use App\Lib\ClientInfo;
use App\Lib\FileManager;
use App\Models\Admin;
use App\Models\Blog;
use App\Models\BookedRoom;
use App\Models\Extension;
use App\Models\HomeSetting;
use App\Models\Language;
use App\Models\Menu;
use App\Models\Receptionist;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Notify\Notify;
use Carbon\Carbon;
use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Str;
use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

if (! function_exists('sanitizeHtml')) {
    /**
     * Sanitize untrusted HTML using Symfony HTML Sanitizer.
     */
    function sanitizeHtml(?string $html): string
    {
        if ($html === null || $html === '') {
            return '';
        }

        static $sanitizer = null;

        if ($sanitizer === null) {
            $config = (new HtmlSanitizerConfig)
                ->allowSafeElements()
                ->allowRelativeLinks()
                ->allowRelativeMedias()
                ->allowLinkSchemes(['http', 'https', 'mailto', 'tel'])
                ->allowMediaSchemes(['http', 'https', 'data'])
                ->allowAttribute('class', '*')
                ->allowAttribute('style', ['p', 'span', 'div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'table', 'tr', 'td', 'th', 'img', 'ul', 'ol', 'li'])
                ->allowAttribute('target', 'a')
                ->allowAttribute('rel', 'a');

            $sanitizer = new HtmlSanitizer($config);
        }

        return $sanitizer->sanitize($html);
    }
}

function slug($string)
{
    return Str::slug((string) $string);
}

function verificationCode($length)
{
    $length = (int) $length;
    if ($length <= 0) {
        return 0;
    }

    $min = 10 ** ($length - 1);
    $max = (10 ** $length) - 1;

    return random_int($min, $max);
}

function getNumber($length = 8)
{
    $characters = '1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $randomString;
}

function loadReCaptcha()
{
    return Captcha::reCaptcha();
}

function loadCustomCaptcha($width = '100%', $height = 46, $bgColor = '#003')
{
    return Captcha::customCaptcha($width, $height, $bgColor);
}

function verifyCaptcha()
{
    return Captcha::verify();
}

function loadExtension($key)
{
    $analytics = Extension::where('act', $key)->where('status', 1)->first();

    return $analytics ? $analytics->generateScript() : '';
}

function getTrx($length = 12)
{
    $characters = 'ABCDEFGHJKMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }

    return $randomString;
}

function getAmount($amount, $length = 2)
{
    $amount = round((float) ($amount ?? 0), $length);

    return $amount + 0;
}

function showAmount($amount, $decimal = 2, $separate = true, $exceptZeros = false)
{
    $separator = $separate ? ',' : '';
    $printAmount = number_format((float) ($amount ?? 0), $decimal, '.', $separator);
    if ($exceptZeros && $decimal > 0) {
        $exp = explode('.', $printAmount);
        if (isset($exp[1]) && (float) $exp[1] == 0.0) {
            $printAmount = $exp[0];
        }
    }

    return $printAmount;
}

function removeElement($array, $value)
{
    return array_diff($array, is_array($value) ? $value : [$value]);
}

function cryptoQR(string $wallet): string
{
    $options = new QROptions([
        'outputType' => QROutputInterface::MARKUP_SVG,
        'outputBase64' => true,
    ]);

    return (new QRCode($options))->render($wallet);
}

function keyToTitle($text)
{
    return ucfirst(preg_replace('/[^A-Za-z0-9 ]/', ' ', (string) $text));
}

function titleToKey($text)
{
    return strtolower(str_replace(' ', '_', (string) $text));
}

function strLimit($title = null, $length = 10)
{
    return Str::limit((string) $title, $length);
}

function getIpInfo()
{
    return ClientInfo::ipInfo();
}

function osBrowser()
{
    return ClientInfo::osBrowser();
}

function getImage(?string $image, $size = null): string
{
    try {
        if ($image !== null && $image !== '') {
            $normalized = ltrim($image, '/');
            if (is_file(public_path($normalized))) {
                return asset($normalized);
            }
            if (is_file($image)) {
                return asset($normalized);
            }
            if (str_contains($normalized, 'resources/') && is_file(base_path($normalized))) {
                return Vite::asset($normalized);
            }
        }

        if (is_string($size) && preg_match('/^\d{1,4}x\d{1,4}$/i', $size)) {
            return route('placeholder.image', $size);
        }
    } catch (Throwable) {
        // Fallback to default image asset.
    }

    return Vite::asset('resources/images/default.png');
}

if (! function_exists('getSetting')) {
    function getSetting(string $key, $default = '')
    {
        return Setting::getOption($key, $default);
    }
}

if (! function_exists('homeSetting')) {
    function homeSetting(string $key, $default = '')
    {
        if ($key === 'all') {
            return HomeSetting::getAll();
        }

        return HomeSetting::getOption($key, $default);
    }
}

if (! function_exists('isTrue')) {
    function isTrue($value): bool
    {
        if (is_string($value)) {
            $value = strtolower(trim($value));

            return in_array($value, ['1', 'true', 'ok', 'on'], true);
        } elseif (is_bool($value)) {
            return $value;
        } elseif (is_numeric($value)) {
            return intval($value) > 0;
        } elseif (is_array($value)) {
            return count($value) > 0;
        }

        return false;
    }
}

function notify($user, $templateName, $shortCodes = null, $sendVia = null, $createLog = true)
{
    if (is_array($user)) {
        $user = (object) $user;
    }

    $general = gs();
    $globalShortCodes = [
        'site_name' => $general->site_name ?? config('app.name'),
        'site_currency' => $general->cur_text ?? 'USD',
        'currency_symbol' => $general->cur_sym ?? '$',
        'fullname' => isset($user->firstname)
            ? trim($user->firstname.' '.($user->lastname ?? ''))
            : ($user->fullname ?? ($user->name ?? 'Guest')),
        'username' => $user->username ?? '',
        'logo' => getImage(getFilePath('logoIcon').'/logo_dark.png'),
        'url' => url('/'),
    ];

    $shortCodes = array_merge($shortCodes ?? [], $globalShortCodes);

    $notify = new Notify($sendVia);
    $notify->templateName = $templateName;
    $notify->shortCodes = $shortCodes;
    $notify->user = $user;
    $notify->createLog = $createLog;
    $notify->userColumn = getColumnName($user);

    return $notify->send();
}

function getColumnName($user): ?string
{
    if ($user instanceof User) {
        return 'user_id';
    }
    if ($user instanceof Admin) {
        return 'admin_id';
    }
    if ($user instanceof Receptionist) {
        return 'receptionist_id';
    }

    return null;
}

function getPaginate($paginate = 20)
{
    return $paginate;
}

function paginateLinks($data)
{
    return $data->appends(request()->query())->links();
}

function menuActive($routeName, $type = null)
{
    if ($type == 3) {
        $class = 'side-menu--open';
    } elseif ($type == 2) {
        $class = 'sidebar-submenu__open';
    } else {
        $class = 'active';
    }

    if (is_array($routeName)) {
        foreach ($routeName as $value) {
            if (request()->routeIs($value)) {
                return $class;
            }
        }
    } elseif (request()->routeIs($routeName)) {
        return $class;
    }
}

function fileUploader($file, $location = null, $size = null, $old = null, $thumb = null)
{
    $fileManager = new FileManager($file);
    $fileManager->path = $location
        ? (str_starts_with($location, DIRECTORY_SEPARATOR) || preg_match('/^[a-zA-Z]:[\\\\\/]/', $location)
            ? $location
            : public_path($location))
        : public_path(genuPath());
    $fileManager->size = $size;
    $fileManager->old = $old;
    $fileManager->thumb = $thumb;
    $fileManager->upload();

    return (empty($location) ? genuPath().'/' : '').$fileManager->filename;
}

function genuPath(string $prefix = ''): string
{
    return 'uploads/'.($prefix ? $prefix.'/' : '').date('Ymd');
}

function fileManager()
{
    return new FileManager;
}

function getFilePath($key)
{
    return fileManager()->$key()->path;
}

function getFileSize($key)
{
    return fileManager()->$key()->size;
}

function getFileThumb($key)
{
    return fileManager()->$key()->thumb ?? '100x100';
}

function getFileExt($key)
{
    return fileManager()->$key()->extensions ?? [];
}

function diffForHumans($date)
{
    $lang = session()->get('lang') ?: app()->getLocale();

    return Carbon::parse($date)->locale($lang)->diffForHumans();
}

function showDateTime($date, $format = 'Y-m-d h:i A')
{
    $lang = session()->get('lang') ?: app()->getLocale();

    return Carbon::parse($date)->locale($lang)->translatedFormat($format);
}

function gatewayRedirectUrl($type = false)
{
    return $type ? 'user.booking.all' : 'user.home';
}

function urlPath($routeName, $routeParam = null)
{
    $url = $routeParam === null ? route($routeName) : route($routeName, $routeParam);
    $basePath = route('home');

    return str_replace($basePath, '', $url);
}

function showMobileNumber($number)
{
    $number = (string) ($number ?? '');
    $length = strlen($number);
    if ($length <= 4) {
        return $number;
    }

    return substr_replace($number, '***', 2, $length - 4);
}

function showEmailAddress($email)
{
    $email = (string) ($email ?? '');
    $atPos = strpos($email, '@');
    if ($atPos === false || $atPos <= 1) {
        return $email;
    }

    return substr_replace($email, '***', 1, $atPos - 1);
}

function getRealIP(): string
{
    $ip = request()?->ip() ?? ($_SERVER['REMOTE_ADDR'] ?? '127.0.0.1');

    return $ip === '::1' ? '127.0.0.1' : $ip;
}

function appendQuery($key, $value)
{
    return request()->fullUrlWithQuery([$key => $value]);
}

function dateSort($a, $b)
{
    return strtotime($a) <=> strtotime($b);
}

function dateSorting($arr)
{
    usort($arr, 'dateSort');

    return $arr;
}

function getSelectedRooms($bookedRooms, $numberOfRooms)
{
    asort($bookedRooms);

    $selectedRooms = [];
    $i = 0;

    foreach ($bookedRooms as $key => $value) {
        if ($i == $numberOfRooms) {
            break;
        }
        $i++;
        $selectedRooms[] = $key;
    }

    return $selectedRooms;
}

function gs()
{
    return Setting::getAll();
}

function dataConvert($data)
{
    $type = $data->data_type ?? ($data->type ?? 'string');

    if ($data->value === null || $data->value === '') {
        return dataDefault($type);
    }

    if ($type === 'int' || $type === 'integer') {
        return intval($data->value);
    } elseif ($type === 'float') {
        return floatval($data->value);
    } elseif ($type === 'json') {
        return json_decode(trim((string) $data->value));
    } elseif ($type === 'serialize') {
        return unserialize(trim((string) $data->value), ['allowed_classes' => false]);
    } elseif ($type === 'bool') {
        return (intval($data->value) > 0) || strtolower((string) $data->value) === 'true';
    }

    return $data->value;
}

function dataDefault(string $type)
{
    return match ($type) {
        'int', 'integer' => 0,
        'float' => 0.0,
        'json' => new stdClass,
        'serialize' => [],
        'bool' => false,
        'string', 'text' => '',
        default => null,
    };
}

function actionTakenBy($item)
{
    if (! $item) {
        return null;
    }

    if (! empty($item->receptionist_id)) {
        return Receptionist::find($item->receptionist_id)?->name;
    }

    if (! empty($item->admin_id)) {
        return Admin::find($item->admin_id)?->name;
    }

    return null;
}

function badgeHtml(int $status): string
{
    if ($status > 0) {
        return '<span class="badge badge--success">'.trans('Enabled').'</span>';
    }

    return '<span><span class="badge badge--danger">'.trans('Disabled').'</span></span>';
}

if (! function_exists('slugify')) {
    function slugify(string $string, int $length = 50): string
    {
        $length = max(5, $length);

        if (mb_strlen($string) > $length) {
            $string = fewWords($string, $length);
        }

        return Str::slug($string);
    }
}

if (! function_exists('fewWords')) {
    function fewWords(?string $message, int $K = 20, string $postFix = ''): string
    {
        $message = trim((string) $message);

        if ($K < 1 || $message === '') {
            return '';
        }

        if (mb_strlen($message) <= $K) {
            return $message;
        }

        $truncated = mb_substr($message, 0, $K);
        $lastSpace = mb_strrpos($truncated, ' ');

        if ($lastSpace !== false && $lastSpace > 0) {
            $truncated = mb_substr($truncated, 0, $lastSpace);
        }

        return rtrim($truncated).$postFix;
    }
}

function defaultLanguage(): Language
{
    try {
        $lang = Language::getDefault();
        if ($lang instanceof Language) {
            return $lang;
        }
    } catch (Throwable) {
        // Fallback when languages table is not yet seeded or migrated.
    }

    return new Language(['code' => 'en', 'name' => 'English', 'native' => 'English', 'is_default' => 1]);
}

function getLanguage(?string $code = null): Language
{
    $language = null;
    if ($code) {
        $language = Language::where('code', $code)->first();
    }

    return $language ?? defaultLanguage();
}

function allLanguage(): Collection
{
    return Language::get()->pluck('name', 'code');
}

function currentLang(): string
{
    return session('lang') ?: defaultLanguage()->code;
}

function menuItems(): array
{
    return Menu::getMainMenu(currentLang());
}

function quickLinks(): array
{
    return Menu::footerQuickLinks(currentLang());
}

function hex2rgb(?string $color): string
{
    $hex = ltrim((string) ($color ?: '3EB74F'), '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
    }
    $parts = sscanf($hex, '%02x%02x%02x');
    if (! is_array($parts) || count($parts) < 3 || $parts[0] === null) {
        return '62, 183, 79';
    }

    return "{$parts[0]}, {$parts[1]}, {$parts[2]}";
}

function __lti(string $key, ?string $defaultText = null): string
{
    if (currentLang() !== 'en') {
        return __($key);
    }

    return $defaultText ?? $key;
}

function recentBlogs(int $limit = 3): Collection
{
    return Blog::recentBlogs($limit);
}

function profileImage(?string $image = null): string
{
    return empty($image) ? Vite::asset('resources/images/user-profile.png') : getImage($image);
}

function ratingHtml(int $rating): string
{
    $html = '';
    $rating = max(0, min(5, $rating));
    for ($i = 0; $i < 5; $i++) {
        $active = $rating > 0 ? 'active' : '';
        $html .= "<i class='fas fa-star {$active}'></i>";
        $rating--;
    }

    return $html;
}

/**
 * Get minimum available rooms between check-in (inclusive) and check-out (exclusive) nights.
 */
function getMinimumAvailableRoom(Carbon $checkInDate, Carbon $checkOutDate, int $roomTypeId): int
{
    $start = $checkInDate->copy()->startOfDay();
    $end = $checkOutDate->copy()->startOfDay();

    $totalRooms = Room::active()->where('room_type_id', $roomTypeId)->count();
    if ($totalRooms === 0) {
        return 0;
    }

    $lastNight = $end->gt($start) ? $end->copy()->subDay() : $start->copy();

    $maxBooked = BookedRoom::active()
        ->whereHas('room', fn ($q) => $q->active()->where('room_type_id', $roomTypeId))
        ->whereBetween('booked_for', [$start->toDateString(), $lastNight->toDateString()])
        ->selectRaw('booked_for, COUNT(DISTINCT room_id) as booked_count')
        ->groupBy('booked_for')
        ->pluck('booked_count')
        ->max() ?? 0;

    return max(0, $totalRooms - (int) $maxBooked);
}

/**
 * JSON POST API call using Laravel HTTP client (replaces deprecated raw cURL).
 */
function callApi(string $url, $params)
{
    $payload = is_string($params) ? $params : json_encode($params);

    return Http::timeout(15)
        ->acceptJson()
        ->withBody($payload, 'application/json')
        ->post($url)
        ->body();
}

/**
 * Generate unique ticket ID.
 *
 * @param  Model|object  $model
 */
function generateTicketId(object $model, string $column): int
{
    $i = 0;
    try {
        do {
            $ticketID = random_int(1000000, 9999999);
            $exists = ($model instanceof Model ? $model->newQuery() : clone $model)
                ->where($column, $ticketID)
                ->exists();
            $i++;
            if ($i > 20) {
                throw new Exception('Failed to generate Ticket ID');
            }
        } while ($exists);
    } catch (Throwable|ModelNotFoundException $e) {
        abort(500, 'Unable to generate ticket identifier.');
    }

    return $ticketID;
}

if (! function_exists('getCookie')) {
    function getCookie(string $key, mixed $default = null): mixed
    {
        return \Illuminate\Support\Facades\Cookie::get($key, $default);
    }
}
