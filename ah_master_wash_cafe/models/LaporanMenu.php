<?php
final class LaporanMenu
{
    public function ringkas(Menu $menu): string
    {
        return $menu->dataUntukLaporan($this);
    }
}
