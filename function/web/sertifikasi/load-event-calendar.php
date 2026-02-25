<?php  
require '../../dbc.php';
require '../../query.php';
// require '../../dbc-prepared.php';

$data = [];

if (isset($_GET["filter"])) {

  $filter = mysqli_escape_string($dbconn, $_GET["filter"]);

  if ($filter != "") {
      $query = "SELECT * FROM event_calendar WHERE end_event >= now() AND title like ?";

      $params = array("s" , $filter);

      $result = queryReadAll_load_event($query,$params);
  }
  else
  {
      $query = "SELECT * FROM event_calendar WHERE end_event >= now()";
      $result = query_load_event($query);
  }

}
else
{
  $query = "SELECT * FROM event_calendar WHERE end_event >= now()";
  $result = query_load_event($query);
}

if($result)
{
  $i = 0;
  while($row = mysqli_fetch_assoc($result))
  {
    $data[$i]['id']    = $row["id"];

    if ($row["session"] != "") {
       $data[$i]['title'] = $row["title"]." - ".$row["session"];
    }
    else
    {
      $data[$i]['title'] = $row["title"];
    }
   
    $data[$i]['start'] = $row["start_event"];
    $data[$i]['end'] = $row["end_event"];
    $data[$i]['description'] = $row["event_info"];
    $i++;
  }

  echo json_encode($data);
}
else
{
  http_response_code(404);
}
?>
