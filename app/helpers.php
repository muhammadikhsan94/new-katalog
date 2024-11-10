<?php
if ( ! function_exists('format_rupiah'))
{
    /**
     * Convert to Format Rupiah
     *
     * @param    integer    required
     * @return    string
     */
    function format_rupiah($data)
    {
        return 'Rp' . number_format($data, 2, ',', '.');
    }
}
if ( ! function_exists('religions'))
{
    /**
     * List Religion
     *
     * @return    array
     */
    function religions()
    {
        return array('Islam', 'Kristen', 'Hindu', 'Budha', 'Katolik');
    }
}
if ( ! function_exists('month_id'))
{
    function month_id($str)
    {
        $month = '';
        switch($str){
            case '01':
                $month = 'Januari';
                break;
            case '02':
                $month = 'Februari';
                break;
            case '03':
                $month = 'Maret';
                break;
            case '04':
                $month = 'April';
                break;
            case '05':
                $month = 'Mei';
                break;
            case '06':
                $month = 'Juni';
                break;
            case '07':
                $month = 'Juli';
                break;
            case '08':
                $month = 'Agustus';
                break;
            case '09':
                $month = 'September';
                break;
            case '10':
                $month = 'Oktober';
                break;
            case '11':
                $month = 'November';
                break;
            case '12':
                $month = 'Desember';
                break;
        }
        return $month;
    }
}
if( !function_exists('bulanIndonesia') ){
    function bulanIndonesia($o=false){
      $obj = [1=> 'Januari', 'Febuari', 'Maret',
                 'April',   'Mei',     'Juni',
               'Juli',    'Agustus', 'September',
               'Oktober', 'November','Desember'];
      if( $o === false )
        return $obj;
      else
        return( $obj[$o] );
    }
}
if( !function_exists( 'tglIndonesia' ) ){
    function tglIndonesia($date)
    {
        $date = strlen($date) > 10 ? substr($date, 0, 10) : $date;
        if( trim($date) != '' ){
          $arr_date = explode('-', $date);
          $month = bulanIndonesia( sprintf("%d", $arr_date[1]) );
          return "{$arr_date[2]} {$month} $arr_date[0]";
        }
        return $date;
    }
}
if (!function_exists('number_to_currency')) {
    function number_to_currency($number, $belakang_koma = 2)
    {
        $new_number = number_format($number, $belakang_koma, ',', '.');
        return 'Rp. '.$new_number;
    }
}
if (!function_exists('number_without_currency')) {
    function number_without_currency($number, $belakang_koma = 2)
    {
        $new_number = number_format($number, $belakang_koma, ',', '.');
        return $new_number;
    }
}
if( !function_exists( 'currDateTime' ) ){
    function currDateTime()
    {
        return date('Y-m-d H:i:s');
    }
  }
  if( !function_exists( 'tglWaktuIndonesia' ) ){
    function tglWaktuIndonesia($date)
    {
        if( trim($date) != '' ){
            $pecah_waktu = explode(' ',$date);
          $arr_date = explode('-', $pecah_waktu[0]);
          $month = bulanIndonesia( sprintf("%d", $arr_date[1]) );
          return "{$arr_date[2]} {$month} $arr_date[0]".' '.$pecah_waktu[1];
        }
        return $date;
    }
  }
  if( !function_exists('tableRow') ){
    function tableRow($label,$data) {
        return "<tr><td><strong>".$label."</strong></td><td width='5px'>:</td><td>".(is_null($data)?'-':$data)."</td></tr>";
    }
}
if (!function_exists('userRole')) {
    function userRole($id)
    {
        $query = "
            SELECT
                u.name,
                u.email,
                rp.peran_id,
                p.nama,
                rp.last_active
            FROM
                users AS u
                JOIN role_pengguna AS rp ON rp.users_id=u.id
                JOIN peran AS p ON p.id=rp.peran_id
            WHERE
                u.id = '".$id."'
            ORDER BY
                rp.last_active DESC
            LIMIT 1
        ";
        $userRole = DB::select($query);
        // dd($userRole);
        return $userRole;
    }
}
if( !function_exists( 'tglIndonesiaShort' ) ){
  function tglIndonesiaShort($date)
  {
      $date = strlen($date) > 10 ? substr($date, 0, 10) : $date;
      if( trim($date) != '' ){
        $arr_date = explode('-', $date);
        $month = bulanIndonesiaShort( sprintf("%d", $arr_date[1]) );
        return "{$arr_date[2]} {$month} $arr_date[0]";
      }
      return $date;
  }
}
if( !function_exists('bulanIndonesiaShort') ){
    function bulanIndonesiaShort($o=false){
      $obj = [1=> 'Jan', 'Feb', 'Mar',
                 'Apr',   'Mei',     'Jun',
               'Jul',    'Agu', 'Sep',
               'Okt', 'Nov','Des'];

      if( $o === false )
        return $obj;
      else
        return( $obj[$o] );
    }
  }
