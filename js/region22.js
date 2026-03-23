/* $Id : region.js 4865 2007-01-31 14:04:10Z paulgao $ */

// 初始化区域对象，添加严格模式避免隐式错误
"use strict";
var region = {
    isAdmin: false,

    /**
     * 加载地区数据核心方法
     * @param {Number|String} parent 父级地区编码
     * @param {Number} type 类型 1-省份 2-城市 3-区县
     * @param {String} target 目标DOM元素ID
     */
    loadRegions: function(parent, type, target) {
        // 空值校验：核心参数不能为空
        if (!parent || !type || !target) {
            console.warn('loadRegions参数不完整：parent=' + parent + ', type=' + type + ', target=' + target);
            return;
        }

        // 转换为数值类型，避免字符串干扰
        parent = Number(parent);
        type = Number(type);

        var code_r = document.getElementById("areaname");
        // 空值校验：元素不存在时跳过
        if (code_r) {
            var code_z = code_r.selectedIndex;
            if (code_z) {
                // 注释代码保留，避免误删
                // var z = code_r.options[code_z].value;
            }
        }

        // 香港铜锣湾特殊处理
        if (type === 1 && parent === 3409) {
            if (code_r) {
                code_r.innerHTML = '<select name="areaname" class="address-select" id="areaname"><option value="3">香港銅鑼灣</option></select>';
            }
            this.hideShowElement('sfzqd', 'none');
            this.hideShowElement('xxdz', '');
            this.hideShowElement('sfqt', 'none');
            this.hideShowElement('sfqtss', 'none');
            this.hideShowElement('sfqtsss', 'none');
            this.hideShowElement('zqdp', 'none');

            var online_sale_z = this.getElementValue('online_sale_z');
            var shdz = document.getElementById('shdz');
            if (shdz && shdz.length < 4 && online_sale_z === 0) {
                // 安全添加option，避免索引越界
                if (shdz.options[3]) {
                    shdz.options[3] = new Option('門市地址', 4);
                } else {
                    shdz.add(new Option('門市地址', 4), 3);
                }
            }
        }

        // 澳门地区特殊处理
        if (type === 1 && parent === 3410) {
            this.hideShowElement('shdz', '', 4);
            // this.hideShowElement('shdz', '', 5);
            if (code_r) {
                code_r.innerHTML = '<select name="areaname" class="address-select" id="areaname"><option value="1">澳門高士德</option><option value="2">沙嘉都喇賈罷麗門市SK</option><option value="6">黑沙環分店MAN</option></select>';
            }

            var shdz = document.getElementById('shdz');
            if (shdz && shdz.length < 4 && this.getElementValue('online_sale_z') === 0) {
                this.hideShowElement('shdz', '', 3);
            }
        } else if (type === 1 && parent !== 3410) {
            this.hideShowElement('shdz', 'none', 4);
            // this.hideShowElement('shdz', 'none', 5);
            var shdz = document.getElementById('shdz');
            if (shdz) {
                shdz.selectedIndex = 0;
            }
        }

        if (type === 1 && parent !== 3410 && parent !== 3409) {
            this.hideShowElement('shdz', 'none', 3);
            var shdz = document.getElementById('shdz');
            if (shdz) {
                shdz.selectedIndex = 0;
            }
        }

        // 安全调用Ajax，确保参数有效
        if (typeof Ajax !== 'undefined' && Ajax.call) {
            Ajax.call(
                this.getFileName(),
                'type=' + type + '&target=' + target + "&parent=" + parent,
                this.response.bind(this), // 绑定this上下文
                "GET",
                "JSON"
            );
        } else {
            console.error('Ajax对象未定义，无法发起请求');
        }
    },

    /**
     * 加载指定国家下的所有省份
     * @param {Number} country 国家编号
     * @param {String} [selName=selProvinces] 列表框名称
     */
    loadProvinces: function(country, selName) {
        if (!country) {
            console.warn('loadProvinces：country参数不能为空');
            return;
        }
        var objName = (typeof selName === "undefined") ? "selProvinces" : selName;
        this.loadRegions(country, 1, objName);
    },

    /**
     * 加载指定省份下的所有城市
     * @param {Number} province 省份编号
     * @param {String} [selName=selCities] 列表框名称
     */
    loadCities: function(province, selName) {
        if (!province) {
            console.warn('loadCities：province参数不能为空');
            return;
        }
        var objName = (typeof selName === "undefined") ? "selCities" : selName;
        this.loadRegions(province, 2, objName);
    },

    /**
     * 加载指定城市下的区县
     * @param {Number} city 城市编号
     * @param {String} [selName=selDistricts] 列表框名称
     */
    loadDistricts: function(city, selName) {
        if (!city) {
            console.warn('loadDistricts：city参数不能为空');
            return;
        }
        var objName = (typeof selName === "undefined") ? "selDistricts" : selName;
        this.loadRegions(city, 3, objName);
    },

    /**
     * 处理下拉列表改变事件
     * @param {HTMLElement} obj 下拉列表元素
     * @param {Number} type 类型
     * @param {String} selName 目标列表框名称
     */
    changed: function(obj, type, selName) {
        // 空值校验：元素不存在或无选项时返回
        if (!obj || !obj.options || obj.options.length === 0) {
            console.warn('changed：下拉列表元素无效或无选项');
            return;
        }
        var parent = obj.options[obj.selectedIndex].value;
        if (!parent) {
            console.warn('changed：选中项value为空');
            return;
        }
        this.loadRegions(parent, type, selName);
    },

    /**
     * Ajax响应处理函数
     * @param {Object} result 响应结果
     * @param {String} text_result 文本响应
     */
    response: function(result, text_result) {
        // 空值校验：结果为空时返回
        if (!result || typeof result !== 'object') {
            console.warn('response：响应结果无效', result);
            return;
        }

        var sel = document.getElementById(result.target);
        // 空值校验：目标元素不存在时返回
        if (!sel) {
            console.warn('response：未找到目标元素#' + result.target);
            return;
        }

        // 清空下拉框并重置选中状态
        sel.length = 1;
        sel.selectedIndex = 0;
        
        // 安全设置显示状态
        var isHide = (result.regions && result.regions.length === 0 && !this.isAdmin && Number(result.type) === 3);
        sel.style.display = isHide ? "none" : '';

        // 兼容触发change事件
        this.triggerEvent(sel, 'change');

        // 处理shdz下拉框逻辑
        var shdz = document.getElementById("shdz");
        var z = '';
        if (shdz && shdz.options && shdz.selectedIndex !== -1) {
            z = shdz.options[shdz.selectedIndex].value;
        }

        // 顺丰自取点相关逻辑（提取为通用方法）
        this.updateSFContent('fds', result.fds, ['sf', 'fsf']);
        this.updateSFContent('ds', result.ds, ['sf', 'fsf']);
        this.updateSFContent('jd', result.jdds, ['jd']);

        // 根据z值设置元素显示状态
        this.setAddressDisplay(z);

        // 加载地区选项
        if (result.regions && Array.isArray(result.regions)) {
            for (var i = 0; i < result.regions.length; i++) {
                var regionItem = result.regions[i];
                // 空值校验：确保region_id和region_name存在
                if (regionItem && regionItem.region_id && regionItem.region_name) {
                    var opt = document.createElement("OPTION");
                    opt.value = regionItem.region_id;
                    opt.text = regionItem.region_name;
                    sel.options.add(opt);
                }
            }
        }
    },

    /**
     * 获取文件名
     * @returns {String} 对应的PHP文件路径
     */
    getFileName: function() {
        return this.isAdmin ? "../region.php" : "region.php";
    },

    // ===== 新增工具方法 =====
    /**
     * 安全获取元素值
     * @param {String} id 元素ID
     * @returns {String|Number} 元素值，不存在时返回空字符串
     */
    getElementValue: function(id) {
        var el = document.getElementById(id);
        return el ? el.value : '';
    },

    /**
     * 安全显示/隐藏元素
     * @param {String} id 元素ID
     * @param {String} display 显示状态(none/'')
     * @param {Number} [index] 下拉框选项索引（可选）
     */
    hideShowElement: function(id, display, index) {
        var el = document.getElementById(id);
        if (!el) {
            console.warn('hideShowElement：未找到元素#' + id);
            return;
        }
        if (typeof index !== 'undefined') {
            if (el.options && el.options[index]) {
                el.options[index].style.display = display;
            } else {
                console.warn('hideShowElement：元素#' + id + '的选项索引' + index + '不存在');
            }
        } else {
            el.style.display = display;
        }
    },

    /**
     * 兼容触发事件
     * @param {HTMLElement} el 元素
     * @param {String} eventName 事件名称
     */
    triggerEvent: function(el, eventName) {
        try {
            if (document.all) {
                el.fireEvent("on" + eventName);
            } else {
                var evt = document.createEvent("HTMLEvents");
                evt.initEvent(eventName, true, true);
                el.dispatchEvent(evt);
            }
        } catch (e) {
            console.error('触发' + eventName + '事件失败：', e);
        }
    },

    /**
     * 更新顺丰/京东相关内容
     * @param {String} containerId 容器ID
     * @param {String} content 要插入的内容
     * @param {Array} checkNames 要检查的复选框name列表
     */
    updateSFContent: function(containerId, content, checkNames) {
        if (!content || !containerId) return;
        
        var isChecked = false;
        // 检查复选框是否被选中
        checkNames.forEach(function(name) {
            var pd = document.getElementsByName(name);
            for (var i = 0; i < pd.length; i++) {
                if (pd[i].checked) {
                    isChecked = true;
                    break;
                }
            }
        });

        if (!isChecked) {
            var container = document.getElementById(containerId);
            if (container) {
                container.innerHTML = content;
            }
        }
    },

    /**
     * 根据地址类型设置元素显示状态
     * @param {String|Number} z 地址类型值
     */
    setAddressDisplay: function(z) {
        z = Number(z);
        // 初始化所有元素为隐藏（避免冗余代码）
        var elements = [
            'sfzqd', 'xxdz', 'sfqt', 'sfqtss', 'zqdp', 'sfqtsss',
            'zqdptl', 'zqdpeb', 'jdqtsss', 'jdzqd'
        ];
        elements.forEach(function(id) {
            this.hideShowElement(id, 'none');
        }.bind(this));

        // 根据z值设置对应元素显示
        switch(z) {
            case 3: // 顺丰自取点
                this.hideShowElement('sfqt', '');
                break;
            case 1: // 顺丰自取点
                this.hideShowElement('sfzqd', '');
                this.hideShowElement('sfqtsss', '');
                break;
            case 2: // 详细地址
                this.hideShowElement('xxdz', '');
                break;
            case 5: // TL自取点
                this.hideShowElement('zqdptl', '');
                break;
            case 6: // EB自取点
                this.hideShowElement('zqdpeb', '');
                break;
            case 7: // JD相关
                this.hideShowElement('zqdpeb', '');
                this.hideShowElement('jdqtsss', '');
                this.hideShowElement('jdzqd', '');
                break;
            default: // 默认显示自取点
                this.hideShowElement('zqdp', '');
                break;
        }
    }
};