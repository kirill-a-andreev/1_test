<?
$time_begin = time();
$count = 40000;
$array = new SplFixedArray($count);

for($i =0; $i<$count; $i++)
{
    $array[$i] = mt_rand(-200, 200);
	if ($i==$count-1) $array->setSize($count);
}



 
// вывод результата
$count = count($array) - 1;
for ($j = 0; $j < $count; $j++){
	$swapped = false;
    for ($i = 0; $i < $count - $j; $i++){
        // если текущий элемент больше следующего
        if ($array[$i] > $array[$i + 1]){
            // меняем местами элементы
			$swapped = true;
            $tmp_var = $array[$i + 1];
            $array[$i + 1] = $array[$i];
            $array[$i] = $tmp_var;
			unset($tmp_var);
        }
    }
	if (!$swapped) break;		// в случае отсутствия обмена прекращаем цикл
	unset($swapped);
}
 
// вывод результата

echo "<pre>";
print_r($array);
echo "</pre>";
$time_end = time();
echo "Время выполнения:", ($time_end-$time_begin), " с.";

