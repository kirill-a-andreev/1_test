<?
$time_begin = time();
$count = 40000;
$array = new SplFixedArray($count);

for($i =0; $i<$count; $i++)
{
    $array[$i] = mt_rand(-200, 200);
	if ($i==$count-1) $array->setSize($count);
}



 
$count = count($array) - 1;
    for ($j = 0; $j < $count; $j++)
    {
        if ($array[$j] > $array[$j + 1])
        {
            $t = $array[$j + 1];
            $array[$j + 1] = $array[$j];
            $array[$j] = $t;
            for ($v = $j; $v > 0; $v--)
            {
                if ($array[$v] < $array[$v - 1])
                {
                    $t = $array[$v - 1];
                    $array[$v - 1] = $array[$v];
                    $array[$v] = $t;
                }
                else break;
            }
        }
    }
 
// вывод результата

echo "<pre>";
print_r($array);
echo "</pre>";
$time_end = time();
echo "Время выполнения:", ($time_end-$time_begin), " с.";

