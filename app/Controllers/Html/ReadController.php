<?php

namespace ModuleKnowledge\Controllers\Html;

class ReadController extends AbstractController
{
    public function readClassical()
    {
        $bookDatas = $this->getBookServiceObj()->_getVolumeBooks('classicalorder');
        $datas = [
            'name' => '经典古籍',
            'brief' => '儒家经典，道家经典，诸子著作',
            'pageCode' => 'home',
            'bookDatas' => $bookDatas,
        ];
        $datas['tdkData']['title'] = '经典古籍在线阅读';
        //print_R($datas);exit();
        return $this->customView('list', $datas);
    }

    public function listYijing($sort = null)
    {
        $code = 'yijing';
        $service = $this->getBookServiceObj();
        $datas = $service->_bookDetail($code, false);
        $bookData = $datas['bookData'];
        $bookData['description'] = '';
        $bookData['name'] = '易象';
        $level = 2;
        $isMobile = $this->isMobile(true);
        $datas['chapterDatas'] = $service->getBookChapterDatas($bookData, $isMobile);
        $datas['mobileNum'] = strpos($sort, 'relate') !== false ? 5 : 4;

        if (empty($sort) || $sort == 'serial') {
            $datas['chapterDatas'] = $service->formatChapterTreeDatas($datas['chapterDatas'], $level);
        } else {
            $datas['chapterDatas'] = $this->formatPointSortDatas($sort, $datas['chapterDatas']);
        }

        $datas = array_merge([
            'tdkData' => ['title' => $bookData['name'] . '-' . '经典古籍阅读'],
            'name' => $bookData['name'],
            'brief' => $bookData['description'],
        ], $datas);
        //print_r($datas); exit();
        $datas['pageCode'] = 'yijing';

        return $this->customView('yijing', $datas);
    }

    public function formatPointSortDatas($sort, $datas)
    {
        $sorted = [];
        $yjDatas = [];
        foreach ($datas as $cData) {
            $cCode = $cData['code'];
            if ($cCode == '') {
                continue;
            }
            $yjDatas[$cCode] = $cData;
            $detail = unserialize($cData['brief']);
            if ($detail['binSerial'] == 14 || $detail['binSerial'] == 20) {
                //print_r($cData);
            }
            if (isset($sorted[$detail['binSerial']])) {
                print_r($cData);

            }
            $sorted[$detail['binSerial']] = $cCode;
            //print_r($detail);
            //print_r($cData);exit();
            //echo "'{$cCode}',\n";
        }
        ksort($sorted);
        //print_r($sorted);exit();
        //print_R($yjDatas);exit();
        if (strpos($sort, 'relate') !== false) {
            $currentCode = str_replace('relate', '', $sort);
            $currentData = $yjDatas[$currentCode];
            $currentData['show_name'] = '原卦';
            //print_r($currentData);

            $results = ['bigData' => ['name' => $currentData['name']], 'subInfos' => []];
            $results['subInfos'][] = $currentData;
            $desc = $currentData['description'];
            //$desc = explode(',', $desc);
            //$cuo = $desc[0] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[];
            //$cuo = $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[];
            $rTypes = [
                'jiao' => '交卦',
                'jiaohu' => '复卦(交互卦)',
                'cuo' => '错卦(对卦、旁通卦)',
                'zong' => '综卦(反卦、覆卦)',
            ];
            $briefStr = '';
            foreach ($rTypes as $rType => $rName) {
                $currentData['description'] = $this->getPointRelate($desc, $rType);
                $currentData['show_name'] = $rName;
                $results['subInfos'][] = $currentData;
                $briefStr .= '|' . $rName;
            }
            $results['bigData']['brief'] = $briefStr;
            //print_r($desc);exit();
            //print_r($results);exit();
            return [$results];

        }
        $formatDatas['bagong'] = [
            [
                'name' => '消息卦(十一月冬至所在月)',
                'infos' => [
                    '24fu', '19lin', '11tai', '34dazhuang', '43guai', '01qian',
                    '44gou', '33dun', '12pi', '20guan', '23bo', '02kun',
                ],
            ],
            [
                'name' => '乾宫（金）',
                'infos' => ['01qian', '44gou', '33dun', '12pi', '20guan', '23bo', '35jin', '14dayou'],
            ],
            [
                'name' => '震宫（木）',
                'infos' => ['51zhen', '16yu', '40xie', '32heng', '46sheng', '48jing', '28daguo', '17sui'],
            ],
            [
                'name' => '坎宫（水）',
                'infos' => ['29kan', '60jie', '03zhun', '63jiji', '49ge', '55feng', '36mingyi', '07shi'],
            ],
            [
                'name' => '艮宫（土）',
                'infos' => ['52gen', '22bish', '26daxu', '41shun', '38kui', '10lv', '61zhongfu', '53jianfs'],
            ],
            [
                'name' => '坤宫（土）',
                'infos' => ['02kun', '24fu', '19lin', '11tai', '34dazhuang', '43guai', '05xu', '08bi'],
            ],
            [
                'name' => '巽宫（木）',
                'infos' => ['57xun', '09xiaoxu', '37jiaren', '42yifl', '25wuwang', '21shihe', '27yi', '18gu'],
            ],
            [
                'name' => '离宫（火）',
                'infos' => ['30li', '56lvhs', '50ding', '64weiji', '04meng', '59huan', '06song', '13tongren'],
            ],
            [
                'name' => '兑宫（金）',
                'infos' => ['58dui', '47kunzs', '45cui', '31xian', '39jian', '15qiands', '62xiaoguo', '54guimei'],
            ],
        ];
        $formatDatas['ejz'] = [
            [
                'name' => '',
                'infos' => ['02kun', '24fu', '07shi', '19lin', '15qiands', '36mingyi', '46sheng', '11tai'],
            ],
            [
                'name' => '',
                'infos' => ['16yu', '51zhen', '40xie', '54guimei', '62xiaoguo', '55feng', '32heng', '34dazhuang'],
            ],
            [
                'name' => '',
                'infos' => ['08bi', '03zhun', '29kan', '60jie', '39jian', '63jiji', '48jing', '05xu'],
            ],
            [
                'name' => '',
                'infos' => ['45cui', '17sui', '47kunzs', '58dui', '31xian', '49ge', '28daguo', '43guai'],
            ],
            [
                'name' => '',
                'infos' => ['23bo', '27yi', '04meng', '41shun', '52gen', '22bish', '18gu', '26daxu'],
            ],
            [
                'name' => '',
                'infos' => ['35jin', '21shihe', '64weiji', '38kui', '56lvhs', '30li', '50ding', '14dayou'],
            ],
            [
                'name' => '',
                'infos' => ['20guan', '42yifl', '59huan', '61zhongfu', '53jianfs', '37jiaren', '57xun', '09xiaoxu'],
            ],
            [
                'name' => '',
                'infos' => ['12pi', '25wuwang', '06song', '10lv', '33dun', '13tongren', '44gou', '01qian'],
            ],
        ];
        $formatDatas['zagua'] = [
            [
                'name' => '杂卦上经',
                'infos' => [
                    '01qian', '02kun', '08bi', '07shi', '19lin', '20guan', '03zhun', '04meng',
                    '51zhen', '52gen', '41shun', '42yifl', '26daxu', '25wuwang', '45cui', '46sheng',
                    '15qiands', '16yu', '21shihe', '22bish', '58dui', '57xun', '17sui', '18gu',
                    '23bo', '24fu', '35jin', '36mingyi', '48jing', '47kunzs',
                ],
            ],
            [
                'name' => '杂卦下经',
                'infos' => [
                    '31xian', '32heng', '59huan', '60jie', '40xie', '39jian', '38kui', '37jiaren',
                    '12pi', '11tai', '34dazhuang', '33dun', '14dayou', '13tongren', '49ge', '50ding',
                    '62xiaoguo', '61zhongfu', '55feng', '56lvhs', '30li', '29kan', '09xiaoxu', '10lv',
                    '05xu', '06song', '28daguo', '44gou', '53jianfs', '27yi', '63jiji', '54guimei', '64weiji', '43guai',
                ],
            ],
        ];
        $fDatas = $formatDatas[$sort];
        $results = [];
        foreach ($fDatas as $index => $subDatas) {
            if (!isset($results[$index])) {
                $results[$index] = ['bigData' => ['name' => $subDatas['name']], 'subInfos' => []];
            }
            foreach ($subDatas['infos'] as $sInfo) {
                $results[$index]['subInfos'][] = $yjDatas[$sInfo];
            }
        }
        //print_R($results);exit();
        return $results;

    }

    public function getPointRelate($desc, $type)
    {
        $datas = $desc;
        $datas = explode(',', $desc);
        if ($type == 'cuo') {
            $str = '';
            foreach ($datas as $data) {
                $str .= $data == 0 ? 1 : 0;
                $str .= ',';
            }
            //echo $str;exit();
            return trim($str, ',');
        }
        if ($type == 'zong') {
            $tmp = $datas;
            $tmp = array_reverse($tmp);
            return implode(',', $tmp);
        }
        if ($type == 'jiao') {
            return $datas[3] . ',' . $datas[4] . ',' . $datas[5] . ',' . $datas[0] . ',' . $datas[1] . ',' . $datas[2];
        }
        if ($type == 'jiaohu') {
            return $datas[1] . ',' . $datas[2] . ',' . $datas[3] . ',' . $datas[2] . ',' . $datas[3] . ',' . $datas[4];
        }
        return $desc;
        //$cuo = $desc[0] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[] . ',' . $desc[];
    }

    public function bookCatalogue($code = null)
    {
        $service = $this->getBookServiceObj();
        $datas = $service->_bookDetail($code, false);
        $bookData = $datas['bookData'];
        $level = $bookData['code'] == 'shijing' ? 3 : 2;
        $isMobile = $this->isMobile(true);
        $datas['chapterDatas'] = $service->getBookChapterDatas($bookData, $isMobile);
        $datas['chapterDatas'] = $service->formatChapterTreeDatas($datas['chapterDatas'], $level);

        $datas = array_merge([
            'tdkData' => ['title' => $bookData['name'] . '-' . '经典古籍阅读'],
            'name' => $bookData['name'],
            'brief' => $bookData['description'],
        ], $datas);
        //print_r($datas); exit();

        $pageCodes = [
            'yijing' => 'yijing',
            'shijing' => 'shijing',
        ];
        $datas['pageCode'] = $pageCodes[$code] ?? 'common';
        return $this->customView('list', $datas);
    }

    public function bookShow($bookCode, $chapterCode)
    {
        $datas = $this->getBookServiceObj()->getChapterDetail($bookCode, $chapterCode, 'array');
        $bookData = $datas['bookData'];
        if (isset($bookData['noteType']) && $bookData['noteType'] == 'inner') {
            $datas['contents'] = $this->formatInnerNote($datas['contents']);
        }

        $datas['bookCode'] = $bookCode;

        $pageCodes = [
            'yijing' => 'yijing',
            'shijing' => 'shijing',
            'chuci' => 'shijing'
        ];
        $datas['pageCode'] = $pageCodes[$bookCode] ?? 'common';
        //$datas['pageCode'] = in_array($bookCode, ['shijing', 'yijing']) ? $bookCode : 'common';
        return $this->customView('detail', $datas);
    }

    public function bookDeep($deepCode)
    {
        $bookCode = $deepCode;
        $chapterCode = '';
        if (strpos($deepCode, '-')) {
            $tmp = explode('-', $deepCode);
            $bookCode = $tmp[0];
            $chapterCode = $tmp[1];
        }
        $datas = $this->getBookServiceObj()->getDeepDetail($bookCode, $chapterCode);
        $bookData = $datas['bookData'];

        $datas['bookCode'] = $bookCode;

        return $this->customView('deep', $datas);
    }

    protected function getRelateInfo($sort, $bookCode, $code, $types = ['pre', 'next'])
    {
        $chapters = $this->getChapterInfos($sort, $bookCode);
        $infos = $chapters['infos'];
        $keys = array_keys($infos);
        $cIndex = array_search($code, $keys);
        $results = $infos[$code];
        foreach ($types as $type) {
            $index = $type == 'pre' ? $cIndex - 1 : $cIndex + 1;

            if ($index < 0 || $index >= count($keys)) {
                $results[$type] = ['code' => '', 'name' => '没有了'];
            } else {
                $results[$type] = $infos[$keys[$index]];
            }
        }
        return $results;
    }

    protected function formatInnerNote($datas)
    {
        foreach ($datas['chapters'] as & $chapter) {
            $i = 0;
            $notes = $chapter['notes'] ?? [];
            $contents = $chapter['content'];
            foreach ($contents as & $content) {
                $mids = explode(')', $content);
                $newContents = [];
                foreach ($mids as $key => $mid) {
                    $index = $key + $i;
                    $note = $notes[$index] ?? '';
                    $note = substr($note, strpos($note, ')') + 1);
                    $note = $note ? '<span class="commentinner" style="display: none; color:#3949ab; font-weight:normal; text-decoration:underline; font-style:oblique;">' . $note . '</span>' : '';
                    $mid .= $key + 1 == count($mids) ? '' : ')' . $note;
                    $newContents[$index] = $mid;
                }
                $i += $key;
                //$content = '<strong class="comment">' . implode('', $newContents) . '</strong>';
                $content = implode('', $newContents);
            }
            $chapter['content'] = $contents;
        }
        return $datas;
    }

    protected function formatNav($datas)
    {
        $path = $this->request->path();
        $pos = strrpos($path, '-');
        $datas['bigNav'] = $pos !== false ? substr($path, 0, $pos) : $path;
        $datas['currentNav'] = $pos !== false ? substr($path, $pos + 1) : $path;
        return $datas;
    }

    protected function viewPath()
    {
        return 'read';
    }

    public function getBasePath()
    {
        return config('knowledge.material_path');
    }
}
