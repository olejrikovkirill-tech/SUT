<?php
declare(strict_types=1);
const DICT=['type'=>'equipment_types','model'=>'models','owner'=>'owners','room'=>'rooms'];
function dictionaries():array {
    $result=[];foreach(DICT as $key=>$table)$result[$key]=run("SELECT name FROM $table ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
    return $result;
}
function changeDictionary(array $p,array $u):void {
    $table=DICT[field($p,'key')]??null;ensure($table);
    $old=field($p,'old',160,false);
    if(!empty($p['remove'])){
        ensure(run("DELETE FROM $table WHERE name=?",[$old])->rowCount()===1);$value='Удалено';
    }else{
        $value=field($p,'value');
        ensure(!one("SELECT name FROM $table WHERE lower(name)=lower(?) AND name<>?",[$value,$old]),'Значение уже есть в справочнике.');
        if($old!=='')ensure(run("UPDATE $table SET name=? WHERE name=?",[$value,$old])->rowCount()===1);
        else run("INSERT INTO $table(name) VALUES(?)",[$value]);
    }
    audit($u['login'],'Справочник',$old.' → '.$value);
}
