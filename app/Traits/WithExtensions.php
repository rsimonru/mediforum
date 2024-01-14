<?php

namespace App\Traits;

use App\Classes\emtSign;

trait WithExtensions
{

    public function getTokenAttribute() {
        return emtSign::sign($this->id);
    }

    public static function getModelData($oQuery, $iModel_id, $iRecordsInPage = 0, $aWithDerived = [], $paginatorName = 'page', $keyBy = 'id') {

        if (!empty($aWithDerived)) {
            $oQuery->with($aWithDerived);
        }
        if ($iModel_id == 0) {
            //$iRecordsInPage = ($iRecordsInPage <= 0 || empty($iRecordsInPage)) ? config('constants.pagination.DEFAULT_PAGE_RECORDS') : $iRecordsInPage;
            $iRecordsInPage = ($iRecordsInPage == 0 ) ? config('constants.pagination.DEFAULT_PAGE_RECORDS') : $iRecordsInPage;
            if ($iRecordsInPage>0) {
                $oRecords = $oQuery->paginate($iRecordsInPage, ['*'], $paginatorName);
                $oRecordsC = $oRecords->getCollection()->keyBy($keyBy);
                $oRecords->setCollection($oRecordsC);
            } else {
                $oRecords = $oQuery->get()->keyBy($keyBy);
            }
        } else {
            $oRecords = $oQuery->get()->first();
        }
        return $oRecords;
    }

}
