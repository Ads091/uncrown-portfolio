<?php
/**
 * "Download CV (PDF)": builds a one-sheet A4 CV for a team member and sends it as a file download.
 * Plain PHP, no libraries: standard PDF fonts (Helvetica, Times Italic) and JPEG images.
 * URL: any member page + ?cv=pdf
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class CTP_CV_PDF {
    const W = 595.28;
    const H = 841.89;
    public $pages = array();
    private $images = array();
    private static $fonts = array( 'F1' => 'Helvetica', 'F2' => 'Helvetica-Bold', 'F3' => 'Helvetica-Oblique', 'F4' => 'Times-Italic' );
    private static function widths() {
        static $w = null;
        if ( null === $w ) { $w = array(
        'F1' => array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,278,278,584,584,584,556,1015,667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,667,778,722,667,611,722,667,944,667,667,611,278,278,278,469,556,333,556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,556,556,333,500,278,556,500,722,500,500,500,334,260,334,584,350,556,350,222,556,333,1000,556,556,333,1000,667,333,1000,350,611,350,350,222,222,333,333,350,556,1000,333,1000,500,333,944,350,500,667,278,333,556,556,556,556,260,556,333,737,370,556,584,333,737,333,400,584,333,333,333,556,537,278,333,333,365,556,834,834,834,611,667,667,667,667,667,667,1000,722,667,667,667,667,278,278,278,278,722,722,778,778,778,778,778,584,778,722,722,722,722,667,667,611,556,556,556,556,556,556,889,500,556,556,556,556,278,278,278,278,556,556,556,556,556,556,556,584,611,556,556,556,556,500,556,500),
        'F2' => array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,278,333,474,556,556,889,722,238,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,333,333,584,584,584,611,975,722,722,722,722,667,611,778,722,278,556,722,611,833,722,778,667,778,722,667,611,722,667,944,667,667,611,333,278,333,584,556,333,556,611,556,611,556,333,611,611,278,278,556,278,889,611,611,611,611,389,556,333,611,556,778,556,556,500,389,280,389,584,350,556,350,278,556,500,1000,556,556,333,1000,667,333,1000,350,611,350,350,278,278,500,500,350,556,1000,333,1000,556,333,944,350,500,667,278,333,556,556,556,556,280,556,333,737,370,556,584,333,737,333,400,584,333,333,333,611,556,278,333,333,365,556,834,834,834,611,722,722,722,722,722,722,1000,722,667,667,667,667,278,278,278,278,722,722,778,778,778,778,778,584,778,722,722,722,722,667,667,611,556,556,556,556,556,556,889,556,556,556,556,556,278,278,278,278,611,611,611,611,611,611,611,584,611,611,611,611,611,556,611,556),
        'F3' => array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,278,278,584,584,584,556,1015,667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,667,778,722,667,611,722,667,944,667,667,611,278,278,278,469,556,333,556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,556,556,333,500,278,556,500,722,500,500,500,334,260,334,584,350,556,350,222,556,333,1000,556,556,333,1000,667,333,1000,350,611,350,350,222,222,333,333,350,556,1000,333,1000,500,333,944,350,500,667,278,333,556,556,556,556,260,556,333,737,370,556,584,333,737,333,400,584,333,333,333,556,537,278,333,333,365,556,834,834,834,611,667,667,667,667,667,667,1000,722,667,667,667,667,278,278,278,278,722,722,778,778,778,778,778,584,778,722,722,722,722,667,667,611,556,556,556,556,556,556,889,500,556,556,556,556,278,278,278,278,556,556,556,556,556,556,556,584,611,556,556,556,556,500,556,500),
        'F4' => array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,250,333,420,500,500,833,778,214,333,333,500,675,250,333,250,278,500,500,500,500,500,500,500,500,500,500,333,333,675,675,675,500,920,611,611,667,722,611,611,722,722,333,444,667,556,833,667,722,611,722,611,500,556,722,611,833,611,556,556,389,278,389,422,500,333,500,500,444,500,444,278,500,500,278,278,444,278,722,500,500,500,500,389,389,278,500,444,667,444,444,389,400,275,400,541,350,500,350,333,500,556,889,500,500,333,1000,500,333,944,350,556,350,350,333,333,556,556,350,500,889,333,980,389,333,667,350,389,556,250,389,500,500,500,500,275,500,333,760,276,500,675,333,760,333,400,675,300,300,333,500,523,250,333,300,310,500,750,750,750,500,611,611,611,611,611,611,889,667,611,611,611,611,333,333,333,333,722,667,722,722,722,722,722,675,722,722,722,722,722,556,611,500,500,500,500,500,500,500,667,444,444,444,444,444,278,278,278,278,500,500,500,500,500,500,500,675,500,500,500,500,500,444,500,444),
        ); }
        return $w;
    }
    public function page( $i ) { while ( count( $this->pages ) <= $i ) { $this->pages[] = ''; } }
    private function out( $p, $s ) { $this->page( $p ); $this->pages[ $p ] .= $s . "\n"; }
    /** Run drawing calls whose output goes underneath what is already on the page. */
    public function underlay( $p, $fn ) { $this->page( $p ); $keep = $this->pages[ $p ]; $this->pages[ $p ] = ''; $fn(); $this->pages[ $p ] = $this->pages[ $p ] . $keep; }
    public static function enc( $s ) {
        $s = (string) $s;
        $s = strtr( $s, array( "\xE2\x80\x8B" => '' ) );
        $c = function_exists( 'mb_convert_encoding' ) ? @mb_convert_encoding( $s, 'Windows-1252', 'UTF-8' ) : utf8_decode( $s );
        return false === $c ? $s : $c;
    }
    public static function tw( $s, $font, $size ) {
        $w = self::widths(); $s = self::enc( $s ); $t = 0; $n = strlen( $s );
        for ( $i = 0; $i < $n; $i++ ) { $t += $w[ $font ][ ord( $s[ $i ] ) ]; }
        return $t * $size / 1000;
    }
    public static function wrap( $text, $font, $size, $maxw ) {
        $lines = array();
        foreach ( preg_split( '/\R/', (string) $text ) as $para ) {
            $line = '';
            foreach ( preg_split( '/\s+/', trim( $para ) ) as $word ) {
                if ( '' === $word ) { continue; }
                $try = '' === $line ? $word : $line . ' ' . $word;
                if ( self::tw( $try, $font, $size ) <= $maxw || '' === $line ) { $line = $try; } else { $lines[] = $line; $line = $word; }
            }
            if ( '' !== $line ) { $lines[] = $line; }
        }
        return $lines;
    }
    private static function c( $hex ) {
        $hex = ltrim( $hex, '#' );
        return sprintf( '%.3F %.3F %.3F', hexdec( substr( $hex, 0, 2 ) ) / 255, hexdec( substr( $hex, 2, 2 ) ) / 255, hexdec( substr( $hex, 4, 2 ) ) / 255 );
    }
    private static function esc( $s ) { return str_replace( array( '\\', '(', ')', "\r" ), array( '\\\\', '\\(', '\\)', '' ), self::enc( $s ) ); }
    /** Text at x, top-based y (baseline placed from the top of the page). */
    public function text( $p, $x, $y, $s, $font = 'F1', $size = 10, $color = '1d1810', $spacing = 0 ) {
        $by = self::H - $y;
        $tc = $spacing ? sprintf( '%.2F Tc ', $spacing ) : '';
        $this->out( $p, sprintf( 'BT %s rg /%s %.2F Tf %s%.2F %.2F Td (%s) Tj ET', self::c( $color ), $font, $size, $tc, $x, $by, self::esc( $s ) ) . ( $spacing ? ' 0 Tc' : '' ) );
    }
    public function rect( $p, $x, $y, $w, $h, $fill = null, $stroke = null, $r = 0, $lw = 0.6 ) {
        $by = self::H - $y - $h; $ops = '';
        if ( $fill ) { $ops .= self::c( $fill ) . ' rg '; }
        if ( $stroke ) { $ops .= self::c( $stroke ) . ' RG ' . sprintf( '%.2F w ', $lw ); }
        $ops .= $r > 0 ? self::rr( $x, $by, $w, $h, $r ) : sprintf( '%.2F %.2F %.2F %.2F re ', $x, $by, $w, $h );
        $ops .= $fill && $stroke ? 'B' : ( $fill ? 'f' : 'S' );
        $this->out( $p, $ops );
    }
    private static function rr( $x, $y, $w, $h, $r ) {
        $r = min( $r, $w / 2, $h / 2 ); $k = 0.5523 * $r;
        return sprintf( '%.2F %.2F m %.2F %.2F l %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F l %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F l %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F l %.2F %.2F %.2F %.2F %.2F %.2F c h ',
            $x + $r, $y, $x + $w - $r, $y, $x + $w - $r + $k, $y, $x + $w, $y + $r - $k, $x + $w, $y + $r,
            $x + $w, $y + $h - $r, $x + $w, $y + $h - $r + $k, $x + $w - $r + $k, $y + $h, $x + $w - $r, $y + $h,
            $x + $r, $y + $h, $x + $r - $k, $y + $h, $x, $y + $h - $r + $k, $x, $y + $h - $r,
            $x, $y + $r, $x, $y + $r - $k, $x + $r - $k, $y, $x + $r, $y );
    }
    public function line( $p, $x1, $y1, $x2, $y2, $color = 'e6dcc2', $lw = 0.6 ) {
        $this->out( $p, sprintf( '%s RG %.2F w %.2F %.2F m %.2F %.2F l S', self::c( $color ), $lw, $x1, self::H - $y1, $x2, self::H - $y2 ) );
    }
    public function circle( $p, $cx, $cy, $r, $fill = null, $stroke = null, $lw = 1 ) {
        $y = self::H - $cy; $k = 0.5523 * $r; $ops = '';
        if ( $fill ) { $ops .= self::c( $fill ) . ' rg '; }
        if ( $stroke ) { $ops .= self::c( $stroke ) . ' RG ' . sprintf( '%.2F w ', $lw ); }
        $ops .= sprintf( '%.2F %.2F m %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c %.2F %.2F %.2F %.2F %.2F %.2F c ',
            $cx + $r, $y, $cx + $r, $y + $k, $cx + $k, $y + $r, $cx, $y + $r, $cx - $k, $y + $r, $cx - $r, $y + $k, $cx - $r, $y,
            $cx - $r, $y - $k, $cx - $k, $y - $r, $cx, $y - $r, $cx + $k, $y - $r, $cx + $r, $y - $k, $cx + $r, $y );
        $ops .= $fill && $stroke ? 'B' : ( $fill ? 'f' : 'S' );
        $this->out( $p, $ops );
    }
    /** Register a JPEG (raw bytes) and return its name, or '' when unusable. */
    public function add_jpeg( $bytes ) {
        $info = @getimagesizefromstring( $bytes );
        if ( ! $info || IMAGETYPE_JPEG !== $info[2] ) { return ''; }
        $ch = isset( $info['channels'] ) ? (int) $info['channels'] : 3;
        $name = 'Im' . ( count( $this->images ) + 1 );
        $this->images[ $name ] = array( 'data' => $bytes, 'w' => $info[0], 'h' => $info[1], 'cs' => 4 === $ch ? 'DeviceCMYK' : ( 1 === $ch ? 'DeviceGray' : 'DeviceRGB' ), 'inv' => 4 === $ch );
        return $name;
    }
    public function img_size( $name ) { return isset( $this->images[ $name ] ) ? array( $this->images[ $name ]['w'], $this->images[ $name ]['h'] ) : array( 0, 0 ); }
    /** Draw an image covering the box (cropped to fill), with rounded corners. */
    public function image_cover( $p, $name, $x, $y, $w, $h, $r = 0 ) {
        if ( ! isset( $this->images[ $name ] ) ) { return; }
        $iw = $this->images[ $name ]['w']; $ih = $this->images[ $name ]['h'];
        $s = max( $w / $iw, $h / $ih ); $dw = $iw * $s; $dh = $ih * $s;
        $dx = $x + ( $w - $dw ) / 2; $dy = $y + ( $h - $dh ) / 2;
        $by = self::H - $y - $h;
        $clip = $r > 0 ? self::rr( $x, $by, $w, $h, $r ) : sprintf( '%.2F %.2F %.2F %.2F re ', $x, $by, $w, $h );
        $this->out( $p, sprintf( 'q %sW n %.2F 0 0 %.2F %.2F %.2F cm /%s Do Q', $clip, $dw, $dh, $dx, self::H - $dy - $dh, $name ) );
    }
    public function link( $p, $x, $y, $w, $h, $url ) { $this->page( $p ); $this->links[ $p ][] = array( $x, self::H - $y - $h, $x + $w, self::H - $y, $url ); }
    public $links = array();

    public function output( $title ) {
        $objs = array(); $n = 0;
        $add = function ( $body ) use ( &$objs, &$n ) { $n++; $objs[ $n ] = $body; return $n; };
        $font_ids = array();
        foreach ( self::$fonts as $k => $base ) { $font_ids[ $k ] = $add( "<< /Type /Font /Subtype /Type1 /BaseFont /$base /Encoding /WinAnsiEncoding >>" ); }
        $img_ids = array();
        foreach ( $this->images as $k => $im ) {
            $dec = $im['inv'] ? ' /Decode [1 0 1 0 1 0 1 0]' : '';
            $img_ids[ $k ] = $add( array( "<< /Type /XObject /Subtype /Image /Width {$im['w']} /Height {$im['h']} /ColorSpace /{$im['cs']} /BitsPerComponent 8 /Filter /DCTDecode$dec /Length " . strlen( $im['data'] ) . ' >>', $im['data'] ) );
        }
        $res = '<< /Font << ';
        foreach ( $font_ids as $k => $id ) { $res .= "/$k $id 0 R "; }
        $res .= '>> /XObject << ';
        foreach ( $img_ids as $k => $id ) { $res .= "/$k $id 0 R "; }
        $res .= '>> >>';
        $pages_id = $n + 1; $n++; $objs[ $pages_id ] = null;
        $kids = array();
        foreach ( $this->pages as $i => $content ) {
            $z = function_exists( 'gzcompress' ) ? gzcompress( $content ) : $content;
            $filter = function_exists( 'gzcompress' ) ? ' /Filter /FlateDecode' : '';
            $cid = $add( array( '<< /Length ' . strlen( $z ) . $filter . ' >>', $z ) );
            $annots = '';
            if ( ! empty( $this->links[ $i ] ) ) {
                $aids = array();
                foreach ( $this->links[ $i ] as $l ) { $aids[] = $add( sprintf( '<< /Type /Annot /Subtype /Link /Rect [%.2F %.2F %.2F %.2F] /Border [0 0 0] /A << /S /URI /URI (%s) >> >>', $l[0], $l[1], $l[2], $l[3], self::esc( $l[4] ) ) ) . ' 0 R'; }
                $annots = ' /Annots [' . implode( ' ', $aids ) . ']';
            }
            $kids[] = $add( sprintf( '<< /Type /Page /Parent %d 0 R /MediaBox [0 0 %.2F %.2F] /Resources %s /Contents %d 0 R%s >>', $pages_id, self::W, self::H, $res, $cid, $annots ) ) . ' 0 R';
        }
        $objs[ $pages_id ] = '<< /Type /Pages /Kids [' . implode( ' ', $kids ) . '] /Count ' . count( $kids ) . ' >>';
        $info = $add( '<< /Title (' . self::esc( $title ) . ') /Producer (Uncrown Portfolio) /CreationDate (D:' . gmdate( 'YmdHis' ) . 'Z) >>' );
        $cat = $add( "<< /Type /Catalog /Pages $pages_id 0 R >>" );
        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n"; $off = array();
        for ( $i = 1; $i <= $n; $i++ ) {
            $off[ $i ] = strlen( $pdf ); $o = $objs[ $i ];
            $pdf .= "$i 0 obj\n" . ( is_array( $o ) ? $o[0] . "\nstream\n" . $o[1] . "\nendstream" : $o ) . "\nendobj\n";
        }
        $x = strlen( $pdf );
        $pdf .= "xref\n0 " . ( $n + 1 ) . "\n0000000000 65535 f \n";
        for ( $i = 1; $i <= $n; $i++ ) { $pdf .= sprintf( "%010d 00000 n \n", $off[ $i ] ); }
        $pdf .= "trailer\n<< /Size " . ( $n + 1 ) . " /Root $cat 0 R /Info $info 0 R >>\nstartxref\n$x\n%%EOF";
        return $pdf;
    }
}

/** Load an image file as JPEG bytes (PNG/WebP/GIF converted on white), scaled down to $max px. */
function ctp_cv_jpeg_from_file( $file, $max = 700 ) {
    if ( ! $file || ! is_readable( $file ) ) { return ''; }
    $bytes = file_get_contents( $file );
    $info = @getimagesizefromstring( $bytes );
    if ( ! $info ) { return ''; }
    $big = max( $info[0], $info[1] ) > $max;
    if ( IMAGETYPE_JPEG === $info[2] && ! $big ) { return $bytes; }
    if ( ! function_exists( 'imagecreatefromstring' ) ) { return IMAGETYPE_JPEG === $info[2] ? $bytes : ''; }
    $src = @imagecreatefromstring( $bytes );
    if ( ! $src ) { return ''; }
    $s = min( 1, $max / max( $info[0], $info[1] ) );
    $w = max( 1, (int) round( $info[0] * $s ) ); $h = max( 1, (int) round( $info[1] * $s ) );
    $dst = imagecreatetruecolor( $w, $h );
    imagefill( $dst, 0, 0, imagecolorallocate( $dst, 255, 255, 255 ) );
    imagecopyresampled( $dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1] );
    ob_start(); imagejpeg( $dst, null, 85 ); $out = ob_get_clean();
    imagedestroy( $src ); imagedestroy( $dst );
    return $out;
}

/** File path for an image given as an attachment ID or a URL on this site. */
function ctp_cv_image_file( $ref ) {
    $ref = trim( (string) $ref );
    if ( '' === $ref ) { return ''; }
    $id = ctype_digit( $ref ) ? (int) $ref : (int) attachment_url_to_postid( $ref );
    if ( $id ) { $f = get_attached_file( $id ); if ( $f && file_exists( $f ) ) { return $f; } }
    $up = wp_get_upload_dir();
    if ( 0 === strpos( $ref, $up['baseurl'] ) ) { $f = $up['basedir'] . substr( $ref, strlen( $up['baseurl'] ) ); if ( file_exists( $f ) ) { return $f; } }
    return '';
}

/** Build the CV PDF for a member and return the bytes. */
function ctp_cv_build( $mid ) {
    $pdf = new CTP_CV_PDF();
    $INK = '1d1810'; $GOLD = 'b06f00'; $MUTED = '6a6253'; $LINE = 'e6dcc2'; $CREAM = 'fffaf0'; $SOFT = 'fff8e6'; $BAR = 'f3ead2'; $FILL = 'e9a100';
    $M = 36; $W = CTP_CV_PDF::W; $H = CTP_CV_PDF::H; $BOTTOM = $H - 46;

    $title = get_the_title( $mid );
    list( $first, $last ) = ctp_member_name_parts( $title );
    $role = (string) get_post_meta( $mid, '_ctp_member_role', true );
    $goal = function_exists( 'ctp_member_goal' ) ? ctp_member_goal( $mid ) : '';
    $open = array();
    if ( function_exists( 'ctp_member_open' ) ) { foreach ( ctp_member_open( $mid ) as $k ) { $open[] = ctp_open_short( $k ); } }
    $levels = ctp_member_skill_levels( $mid ); arsort( $levels );
    $expertise = ctp_member_expertise( $mid );
    $about_raw = trim( (string) get_post_meta( $mid, '_ctp_member_about', true ) );
    if ( '' === $about_raw ) { $about_raw = (string) get_post_field( 'post_content', $mid ); }
    $about = ctp_member_about_parts( $about_raw );
    $edu = ctp_member_education( $mid );
    $certs = ctp_member_certs( $mid );

    // ---------- Header ----------
    $pdf->page( 0 );
    $pdf->rect( 0, 0, 0, $W, 6, 'e9a100' );
    $pdf->text( 0, $M, 30, 'CURRICULUM VITAE', 'F2', 7.5, $GOLD, 2.2 );
    $brand = function_exists( 'ctp_brand_name' ) ? ctp_brand_name() : get_bloginfo( 'name' );
    $bw = CTP_CV_PDF::tw( strtoupper( $brand ), 'F2', 7.5 ) + 2.2 * strlen( $brand );
    $pdf->text( 0, $W - $M - $bw, 30, strtoupper( $brand ), 'F2', 7.5, $MUTED, 2.2 );
    $hy = 46; $ph = 118; $pw = 96; $tx = $M;
    $photo_file = has_post_thumbnail( $mid ) ? get_attached_file( get_post_thumbnail_id( $mid ) ) : '';
    $photo = $photo_file ? $pdf->add_jpeg( ctp_cv_jpeg_from_file( $photo_file, 600 ) ) : '';
    if ( $photo ) { $pdf->image_cover( 0, $photo, $M, $hy, $pw, $ph, 10 ); $pdf->rect( 0, $M, $hy, $pw, $ph, null, $LINE, 10 ); $tx = $M + $pw + 22; }
    $ty = $hy + 6;
    if ( $role ) {
        $rw = CTP_CV_PDF::tw( strtoupper( $role ), 'F2', 7 ) + 1.2 * strlen( $role ) + 18;
        $pdf->rect( 0, $tx, $ty, $rw, 16, $SOFT, 'eedcae', 8 );
        $pdf->text( 0, $tx + 9, $ty + 10.8, strtoupper( $role ), 'F2', 7, $GOLD, 1.2 );
        $ty += 26;
    }
    $nameSize = CTP_CV_PDF::tw( $first, 'F2', 30 ) > ( $W - $M - $tx ) ? 24 : 30;
    $pdf->text( 0, $tx, $ty + $nameSize * .8, $first, 'F2', $nameSize, $INK );
    $ty += $nameSize * .95;
    if ( $last ) { $pdf->text( 0, $tx, $ty + 18, $last, 'F2', 20, $GOLD ); $ty += 26; }
    if ( $goal || $open ) {
        $bx = $tx; $by = $ty + 6; $bwid = $W - $M - $tx; $bh = 34;
        $pdf->rect( 0, $bx, $by, $bwid, $bh, $SOFT, 'eedcae', 8 );
        $cx = $bx + 12;
        if ( $goal ) {
            $pdf->text( 0, $cx, $by + 13, 'AIMING FOR', 'F2', 6, $MUTED, 1.4 );
            $pdf->text( 0, $cx, $by + 26, $goal, 'F2', 10.5, $INK );
            $cx += max( CTP_CV_PDF::tw( $goal, 'F2', 10.5 ), 60 ) + 20;
        }
        if ( $open ) {
            $pdf->text( 0, $cx, $by + 13, 'OPEN TO', 'F2', 6, $MUTED, 1.4 );
            $pdf->text( 0, $cx, $by + 26, implode( '  ·  ', $open ), 'F1', 9, $INK );
        }
        $ty = $by + $bh;
    }
    $top = max( $hy + $ph, $ty ) + 18;

    // ---------- Columns ----------
    $SX = $M; $SW = 168; $MX = $M + $SW + 22; $MW = $W - $M - $MX;
    $col = array( 'p' => 0, 'y' => $top + 18 );
    $side = array( 'p' => 0, 'y' => $top + 18 );
    $need = function ( &$c, $h, $is_side ) use ( $pdf, $BOTTOM, $M, $SX, $SW, $CREAM, $LINE ) {
        if ( $c['y'] + $h <= $BOTTOM ) { return; }
        $c['p']++; $c['y'] = $M + 14; $pdf->page( $c['p'] );
        if ( $is_side ) { $pdf->rect( $c['p'], $SX, $M, $SW, $BOTTOM - $M, $CREAM, $LINE, 10 ); $c['y'] = $M + 18; }
    };
    $label = function ( $p, $x, $y, $t, $color ) use ( $pdf, $GOLD ) {
        $pdf->line( $p, $x, $y - 2.6, $x + 12, $y - 2.6, 'c8102e', 0.8 );
        $pdf->text( $p, $x + 17, $y, strtoupper( $t ), 'F2', 6.8, $GOLD, 1.5 );
    };

    // Sidebar: skills
    $ix = $SX + 14; $iw = $SW - 28;
    if ( $levels ) {
        $label( $side['p'], $ix, $side['y'], 'Skills', $GOLD ); $side['y'] += 16;
        $pdf->text( $side['p'], $ix, $side['y'], 'Skill levels', 'F2', 12, $INK ); $side['y'] += 14;
        foreach ( $levels as $name => $lv ) {
            $need( $side, 22, true );
            $pdf->text( $side['p'], $ix, $side['y'] + 8, $name, 'F2', 8.5, $INK );
            $vt = (int) $lv . '%'; $pdf->text( $side['p'], $ix + $iw - CTP_CV_PDF::tw( $vt, 'F2', 8 ), $side['y'] + 8, $vt, 'F2', 8, $GOLD );
            $pdf->rect( $side['p'], $ix, $side['y'] + 12, $iw, 4.5, $BAR, null, 2.25 );
            $pdf->rect( $side['p'], $ix, $side['y'] + 12, max( 4.5, $iw * min( 100, (int) $lv ) / 100 ), 4.5, $FILL, null, 2.25 );
            $side['y'] += 24;
        }
        $side['y'] += 10;
    }
    if ( $expertise ) {
        $need( $side, 40, true );
        $label( $side['p'], $ix, $side['y'], 'Expertise', $GOLD ); $side['y'] += 16;
        $pdf->text( $side['p'], $ix, $side['y'], 'What I do', 'F2', 12, $INK ); $side['y'] += 12;
        foreach ( $expertise as $item ) {
            $lines = $item['text'] ? CTP_CV_PDF::wrap( $item['text'], 'F1', 7.6, $iw - 12 ) : array();
            $need( $side, 14 + 10 * count( $lines ), true );
            $pdf->circle( $side['p'], $ix + 3, $side['y'] + 6.5, 2.4, $FILL );
            $pdf->text( $side['p'], $ix + 12, $side['y'] + 9, $item['title'], 'F2', 8.8, $INK );
            $side['y'] += 12;
            foreach ( $lines as $l ) { $pdf->text( $side['p'], $ix + 12, $side['y'] + 8, $l, 'F1', 7.6, $MUTED ); $side['y'] += 9.6; }
            $side['y'] += 6;
        }
    }

    // Main: about
    $x = $MX; $w = $MW;
    $sep = function () use ( &$col, $pdf, $x, $w, $LINE ) { $col['y'] += 4; $pdf->line( $col['p'], $x, $col['y'], $x + $w, $col['y'], $LINE, 0.6 ); $col['y'] += 18; };
    if ( $about['lead'] || $about['rest'] ) {
        $label( $col['p'], $x, $col['y'], 'About me', $GOLD ); $col['y'] += 18;
        if ( $about['lead'] ) {
            foreach ( CTP_CV_PDF::wrap( '“' . $about['lead'] . '”', 'F4', 15, $w ) as $l ) { $need( $col, 18, false ); $pdf->text( $col['p'], $x, $col['y'] + 11, $l, 'F4', 15, $INK ); $col['y'] += 17.5; }
            $col['y'] += 5;
        }
        if ( $about['rest'] ) {
            foreach ( CTP_CV_PDF::wrap( $about['rest'], 'F1', 9.2, $w ) as $l ) { $need( $col, 14, false ); $pdf->text( $col['p'], $x, $col['y'] + 9, $l, 'F1', 9.2, '3b3428' ); $col['y'] += 13.4; }
        }
        $col['y'] += 6;
    }
    if ( $edu ) {
        $sep(); $need( $col, 60, false );
        $label( $col['p'], $x, $col['y'], 'Education', $GOLD ); $col['y'] += 16;
        $pdf->text( $col['p'], $x, $col['y'], 'Where I studied', 'F2', 13, $INK ); $col['y'] += 14;
        $count = count( $edu );
        foreach ( $edu as $i => $e ) {
            $lvl = $e['level'] ? CTP_CV_PDF::wrap( $e['level'], 'F1', 8.2, $w - 108 ) : array();
            $sch = CTP_CV_PDF::wrap( $e['school'], 'F2', 9.8, $w - 108 );
            $hgt = 12 * count( $sch ) + 10.5 * count( $lvl ) + 12;
            $need( $col, $hgt, false );
            $cy = $col['y'] + 7;
            if ( $i < $count - 1 ) { $pdf->line( $col['p'], $x + 4.5, $cy + 4, $x + 4.5, $col['y'] + $hgt + 3, 'eed9a6', 1 ); }
            $pdf->circle( $col['p'], $x + 4.5, $cy, 3.6, $e['now'] ? $FILL : 'ffffff', $FILL, 1.1 );
            $pdf->text( $col['p'], $x + 16, $col['y'] + 10, strtoupper( $e['years'] ), 'F2', 7.4, $GOLD, 0.8 );
            $yy = $col['y'] + 10;
            foreach ( $sch as $l ) { $pdf->text( $col['p'], $x + 104, $yy, $l, 'F2', 9.8, $INK ); $yy += 12; }
            foreach ( $lvl as $l ) { $pdf->text( $col['p'], $x + 104, $yy, $l, 'F1', 8.2, $MUTED ); $yy += 10.5; }
            $col['y'] += $hgt;
        }
        $col['y'] += 2;
    }
    if ( $certs ) {
        $sep(); $need( $col, 90, false );
        $label( $col['p'], $x, $col['y'], 'Certificates & achievements', $GOLD ); $col['y'] += 16;
        $pdf->text( $col['p'], $x, $col['y'], 'Recognition', 'F2', 13, $INK ); $col['y'] += 12;
        foreach ( $certs as $c ) {
            $file = ''; $im = '';
            if ( $c['full'] ) { $file = ctp_cv_image_file( $c['full'] ); }
            if ( $file ) { $im = $pdf->add_jpeg( ctp_cv_jpeg_from_file( $file, 900 ) ); }
            $tw = $im ? 104 : 0; $bx = $x + ( $im ? $tw + 12 : 0 ); $bw = $w - ( $bx - $x ) - 10;
            $tl = CTP_CV_PDF::wrap( $c['title'], 'F2', 9, $bw );
            $meta = implode( ' · ', array_filter( array( $c['date'], $c['event'] ) ) );
            $ml = $meta ? CTP_CV_PDF::wrap( $meta, 'F1', 7.6, $bw ) : array();
            $hgt = max( $im ? 74 + 16 : 0, 18 + 11.5 * count( $tl ) + 10 * count( $ml ) + 16 );
            $need( $col, $hgt + 8, false );
            $pdf->rect( $col['p'], $x, $col['y'], $w, $hgt, 'ffffff', $LINE, 8 );
            if ( $im ) { $pdf->image_cover( $col['p'], $im, $x + 8, $col['y'] + 8, $tw, $hgt - 16, 5 ); if ( $c['full'] ) { $pdf->link( $col['p'], $x + 8, $col['y'] + 8, $tw, $hgt - 16, $c['full'] ); } }
            $yy = $col['y'] + 16;
            if ( $c['type'] && $c['type'] !== $c['title'] ) { $pdf->text( $col['p'], $bx + 4, $yy, strtoupper( $c['type'] ), 'F2', 6.4, $GOLD, 1 ); $yy += 12; }
            foreach ( $tl as $l ) { $pdf->text( $col['p'], $bx + 4, $yy, $l, 'F2', 9, $INK ); $yy += 11.5; }
            $yy += 2;
            foreach ( $ml as $l ) { $pdf->text( $col['p'], $bx + 4, $yy, $l, 'F1', 7.6, $MUTED ); $yy += 10; }
            $col['y'] += $hgt + 8;
        }
    }

    // Sidebar box on the first page: as tall as the taller column there, never past the footer.
    $end0 = $BOTTOM;
    if ( 0 === $side['p'] && 0 === $col['p'] ) { $end0 = min( $BOTTOM, max( $side['y'], $col['y'] ) + 10 ); }
    elseif ( 0 === $side['p'] ) { $end0 = $BOTTOM; }
    $pdf->underlay( 0, function () use ( $pdf, $SX, $top, $SW, $end0, $CREAM, $LINE ) { $pdf->rect( 0, $SX, $top, $SW, $end0 - $top, $CREAM, $LINE, 10 ); } );

    // Footer on every page
    $url = get_permalink( $mid );
    $n = count( $pdf->pages );
    foreach ( $pdf->pages as $p => $unused ) {
        $pdf->line( $p, $M, $H - 30, $W - $M, $H - 30, $LINE, 0.6 );
        $pdf->text( $p, $M, $H - 18, $url, 'F1', 7, $MUTED );
        $pdf->link( $p, $M, $H - 26, CTP_CV_PDF::tw( $url, 'F1', 7 ), 10, $url );
        $pt = $n > 1 ? sprintf( '%d / %d', $p + 1, $n ) : $brand . ' Portfolio';
        $pdf->text( $p, $W - $M - CTP_CV_PDF::tw( $pt, 'F1', 7 ), $H - 18, $pt, 'F1', 7, $MUTED );
    }
    return $pdf->output( ctp_member_full_name( $title ) . ' - CV' );
}

/** ?cv=pdf on a member page sends the CV as a download. */
function ctp_cv_download() {
    if ( ! isset( $_GET['cv'] ) || 'pdf' !== $_GET['cv'] || ! is_singular( 'ctp_member' ) ) { return; }
    $mid = get_queried_object_id();
    if ( ! $mid || 'publish' !== get_post_status( $mid ) ) { return; }
    $bytes = ctp_cv_build( $mid );
    $file = sanitize_file_name( ctp_member_full_name( get_the_title( $mid ) ) . '-CV.pdf' );
    nocache_headers();
    header( 'Content-Type: application/pdf' );
    header( 'Content-Disposition: attachment; filename="' . $file . '"' );
    header( 'Content-Length: ' . strlen( $bytes ) );
    header( 'X-Robots-Tag: noindex' );
    echo $bytes; // phpcs:ignore WordPress.Security.EscapeOutput
    exit;
}
add_action( 'template_redirect', 'ctp_cv_download', 1 );
