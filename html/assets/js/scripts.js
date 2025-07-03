/*
-----------------------------
 - scripts.js
-----------------------------
*/
(function($) {
  const deviceLS = window.matchMedia('(max-width: 1100px)');
  const deviceM  = window.matchMedia('(max-width: 840px)');
  const deviceS  = window.matchMedia('(max-width: 520px)');

  //スクロールバーの幅
  function scrollBarCalc () {
    const scrollbarWidth = window.innerWidth - document.body.clientWidth;
    return scrollbarWidth;
  }

  /* - ヘッダーナビゲーション
  /* ---------------------------------*/
  function headerNavigation() {
    let menuBtn = document.querySelector('.l-menu-btn');
    let siteNav = document.querySelector('.l-header__site-navigation');
    const scrollbarWidth = scrollBarCalc();

    //ハンバーガーメニュー
    menuBtn.addEventListener('click', () => {
      if (!menuBtn.classList.contains('is-active')) {
        //開く
        menuBtn.classList.add('is-active');
        menuBtn.setAttribute('aria-label', 'メニューを閉じる');
        siteNav.classList.add('is-active');
        document.body.classList.add('is-non-scroll');
        subNavToggle(false);
        if(scrollbarWidth != 0) {//スクロールバーのがたつき対応
          document.querySelector('.l-header__menu-btn').style.paddingRight = scrollbarWidth + 'px';
        }
      } else {
        //閉じる
        menuBtn.classList.remove('is-active');
        menuBtn.setAttribute('aria-label', 'メニューを開く');
        siteNav.classList.remove('is-active');
        document.body.classList.remove('is-non-scroll');
        if(scrollbarWidth != 0) {//スクロールバーのがたつき対応
          document.querySelector('.l-header__menu-btn').removeAttribute('style');
        }
      }
    });

    //サブメニュー
    let subnav        = document.querySelector('.js-sub-nav');
    let subnavBtn     = document.querySelector('.js-sub-nav-btn');
    let subnavOverlay = document.querySelector('.c-overlay.-sub-nav');

    function subNavToggle(flag) {
      if (flag) {
        //開く
        subnavBtn.setAttribute('aria-label', '閉じる');
        subnavBtn.classList.add('is-active');
        subnavBtn.classList.add('is-open');
        subnav.setAttribute('aria-hidden', 'false');
        subnavOverlay.classList.add('is-show');
      } else {
        //閉じる
        subnavBtn.setAttribute('aria-label', '開く');
        if (location.pathname.indexOf('/jobs/') == -1) {
          subnavBtn.classList.remove('is-active');
        }
        subnavBtn.classList.remove('is-open');
        subnav.setAttribute('aria-hidden', 'true');
        subnavOverlay.classList.remove('is-show');
      }
    }

    subnavBtn.addEventListener('click', () => {
      if (!subnavBtn.classList.contains('is-open')) {
        subNavToggle(true);
      } else {
        subNavToggle(false);
      }
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.js-sub-nav')) {
        if (!e.target.closest('.js-sub-nav-btn')) {
          subNavToggle(false);
        }
      }
    });

    //アコーディオン
    const $headerAcBtn = $('.js-header-ac-btn');
    if (deviceM.matches) {
      $headerAcBtn.each(function() {
        acc($(this), 'close');
      });
    }

    $headerAcBtn.on('click', function() {
      if ($(this).hasClass('is-open')) {
        acc($(this), 'close');
      } else {
        acc($(this), 'open');
      }
    });

    function acc(ele, flag) {
      const $btn = ele;
      const $content = $('#' + $btn.attr('aria-controls'));

      if (flag == 'close') {
        $btn.removeClass('is-open').attr({
          'aria-expanded': 'false',
          'aria-label'   : '開く'
        });
        $content.slideUp(100).attr({'aria-hidden': 'true'});
      } else {
        $btn.addClass('is-open').attr({
          'aria-expanded': 'true',
          'aria-label'   : '開じる'
        });
        $content.slideDown(100).attr({'aria-hidden': 'false'});
      }
    }

    window.addEventListener('resize', resizeWindow);
    function resizeWindow() {
      ariaRemove(deviceM.matches);
    }

    function ariaRemove(match) {
      if (!match) {
        $headerAcBtn.each(function() {
          const $btn = $(this);
          const $content = $('#' + $btn.attr('aria-controls'));
          $content.removeAttr('aria-hidden style');//styleなどを削除
        });
      } else {
        $headerAcBtn.each(function() {//開閉機能を付ける
          const $btn = $(this);
          if ($btn.data('accopen') == true) {
            acc($btn, 'open');
          } else {
            acc($btn, 'close');
          }
        });
      }
    }

    $(window).on('scroll', function() {
      scrollValue = $(this).scrollTop();
      minimumHeader(scrollValue);
    });

    function minimumHeader (w) {
      let winScrollTop = w;
      const header  = document.querySelector('.l-header');
      const gNav    = document.querySelector('.l-global-navigation');
      const menuBtn = document.querySelector('.l-menu-btn');

      if (winScrollTop >= 200) {
        header.classList.add('is-minimum');
        gNav.classList.add('is-minimum');
        menuBtn.classList.add('is-minimum');
      }
      if (winScrollTop < 125) {
        header.classList.remove('is-minimum');
        gNav.classList.remove('is-minimum');
        menuBtn.classList.remove('is-minimum');
      }
    }

    //カレント表示
    if (location.pathname.indexOf('/jobs/') != -1) {//お仕事を探す
      //お仕事紹介依頼フォーム
      if (location.pathname.indexOf('/jobs/referral/') != -1) {
        document.querySelector('.l-global-navigation__link.-contact').classList.add('is-active');
      } else {
        document.querySelector('.l-global-navigation__link.-search').classList.add('is-active');
      }
    }
    if (location.pathname.indexOf('/feature/') != -1) {//お仕事特集
      document.querySelector('.l-global-navigation__link.-feature').classList.add('is-active');
    }
    if (location.pathname.indexOf('/about/') != -1) {//サイトについて
      document.querySelector('.l-global-navigation__link.-about').classList.add('is-active');
    }
    if (location.pathname.indexOf('/media/') != -1) {//コラム
      document.querySelector('.l-global-navigation__link.-media').classList.add('is-active');
    }
    if (location.pathname.indexOf('/keep/') != -1) {//気になる求人
      document.querySelector('.l-global-navigation__link.-keep').classList.add('is-active');
    }
    if (location.pathname.indexOf('/contact/') != -1) {//お問い合わせ
      document.querySelector('.l-global-navigation__link.-contact').classList.add('is-active');
    }

  }

  /* - タブ
  /* ---------------------------------*/
  function tabPanel() {
    const tabs = document.querySelectorAll('[role="tab"]');

    tabs.forEach(tab => {
      tab.addEventListener('click', changeTabs);
    });

    function changeTabs(e) {
      const target  = e.target;
      const tabBtn  = target.closest('[role="tab"]');
      const tabArea = target.closest('.js-tab');
      //タブから選択状態を削除
      tabArea
        .querySelectorAll('[aria-selected="true"]')
        .forEach(t => t.setAttribute('aria-selected', false));

      // タブの選択
      tabBtn.setAttribute('aria-selected', true);

      // すべてのタブパネルを非表示
      tabArea
        .querySelectorAll('[role="tabpanel"]')
        .forEach(p => p.setAttribute('hidden', true));

      // 選択されたパネルを表示
      tabArea.parentNode
        .querySelector(`#${tabBtn.getAttribute('aria-controls')}`)
        .removeAttribute('hidden');
    }

  }

  /* - タブ2 上下にタブがあるタイプ
  /* ---------------------------------*/
  function tabPanel2() {
    const tabs = document.querySelectorAll('[role="tab2"]');

    tabs.forEach(tab => {
      tab.addEventListener('click', changeTabs);
    });

    function changeTabs(e) {
      const target  = e.target;
      const tabBtn  = target.closest('[role="tab2"]');
      const tabArea = target.closest('.js-tab2');
      // 上下のタブから選択状態を削除
      tabArea
        .querySelectorAll('[aria-selected="true"]')
        .forEach(t => t.setAttribute('aria-selected', false));

      // 上下のタブの選択
      tabArea.parentNode
        .querySelectorAll(`[aria-controls=${tabBtn.getAttribute('aria-controls')}]`)
        .forEach(t => t.setAttribute('aria-selected', true));

      // すべてのタブパネルを非表示
      tabArea
        .querySelectorAll('[role="tabpanel"]')
        .forEach(p => p.setAttribute('hidden', true));

      // 選択されたパネルを表示
      tabArea.parentNode
        .querySelector(`#${tabBtn.getAttribute('aria-controls')}`)
        .removeAttribute('hidden');

      // パネル上部にスクロール
      tabArea.scrollIntoView();
      const headerHeight = document.querySelector('.l-header').offsetHeight;
      const scrolledY = window.scrollY;
      if(scrolledY){
        window.scroll(0, scrolledY - headerHeight);
      }
    }
  }

  /* - 条件選択 モーダル
  /* ---------------------------------*/
  function selectModal() {
    const openBtn   = document.querySelectorAll('.js-select-modal-open');
    const overlay   = document.querySelector('.c-overlay.-modal');
    const modalWrap = document.querySelector('.p-select-modal-wrap');
    const modals    = modalWrap.querySelectorAll('.p-select-modal');
    const closeBtn  = document.querySelectorAll('.js-select-modal-close');
    let modalId;
    let thisModal;
    const scrollbarWidth = scrollBarCalc();

    //----- 開く
    openBtn.forEach(function (btn) {
      btn.addEventListener('click', openModal);
    });

    function openModal(e) {
      const target = e.target;
      modalId      = target.dataset.modalId;
      thisModal    = document.getElementById(modalId);
      overlay.classList.add('is-show');
      modalWrap.classList.add('is-show');
      thisModal.classList.add('is-show');
      thisModal.setAttribute('role', 'dialog');
      thisModal.setAttribute('aria-modal', 'true');
      document.body.classList.add('is-non-scroll');

      if(scrollbarWidth != 0) {//スクロールバーのがたつき対応
        document.querySelector('.l-header__menu-btn').style.paddingRight = scrollbarWidth + 'px';
        document.querySelector('.l-header').style.paddingRight = scrollbarWidth + 'px';
      }

      //サイドバーからのモーダルオープン
      if (document.querySelector('.p-side-area') != null) {
        const sideAreas = document.querySelectorAll('.p-side-area');
          sideAreas.forEach(area => {
          area.classList.add('in-modal');
        });
      }
    }

    //----- 閉じる
    closeBtn.forEach(btn => {
      btn.addEventListener('click', closeModal);
    });
    overlay.addEventListener('click', closeModal);

    let labelArray = [];
    let nameArray  = [];

    function closeModal(e) {
      overlay.classList.remove('is-show');
      modalWrap.classList.remove('is-show');
      modals.forEach(modal => {
        modal.classList.remove('is-show');
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');
      });
      document.body.classList.remove('is-non-scroll');

      if(scrollbarWidth != 0) {//スクロールバーのがたつき対応
        document.querySelector('.l-header__menu-btn').removeAttribute('style');
        document.querySelector('.l-header').removeAttribute('style');
      }

      //閉じたときに条件のラベルをarrayに入れる
      const btnId     = '[data-modal-id="' + modalId + '"]';
      const thisBtn   = document.querySelector(btnId);
      const checkboxs = thisModal.querySelectorAll('.c-input-checkbox__input');

      labelArray = [];
      nameArray  = [];

      checkboxs.forEach(checkbox => {//条件のラベルを配列へ
        if (checkbox.checked) {
          //全てのチェックが付いている場合は
          //大カテラベルだけを配列に入れる
          if (checkbox.getAttribute('data-all-checks') != 'true') {
            labelArray.push(checkbox.getAttribute('data-name'));
            nameArray.push(checkbox.getAttribute('name'));
          }
        }
      });

      //トップページ ボタンに条件のラベルを返す
      if (document.querySelector('.js-select-modal-label') != null) {
        if (labelArray.length === 0) {
          thisBtn.textContent = thisBtn.dataset.label;
          thisBtn.classList.remove('is-in-text');
        } else {
          let text = labelArray.join(',');
          thisBtn.textContent = text;
          thisBtn.classList.add('is-in-text');
        }
      }

      //お仕事を探す ダミーチェックボックスの表示
      if (document.getElementById('js-modal-select-check-values') != null) {
        dummyCheckboxShow();
      }

      //お仕事を探す サイド職種カテゴリ 条件の表示
      if (document.querySelector('.js-modal-select-side-labels') != null) {
        sideCategoryLabel();
      }

      //サイドバーからのモーダルクローズ
      if (document.querySelector('.p-side-area') != null) {
        const sideAreas = document.querySelectorAll('.p-side-area');
          sideAreas.forEach(area => {
          area.classList.remove('in-modal');
        });
      }
    }

    //----- お仕事を探すトップ サイド職種カテゴリ 条件の表示
    function sideCategoryLabel() {
      const showAreas = document.querySelectorAll('.js-modal-select-side-labels');
      let showArea;

      showAreas.forEach(area => {//サイド職種カテゴリを表示するエリアをset
        if (area.getAttribute('data-modal-category-area') == modalId) {
          showArea = area;
        }
      });

      if (labelArray.length !== 0) {
        let text = labelArray.join(' / ');
        showArea.textContent = text;
        showArea.classList.remove('is-hide');
      } else {
        showArea.textContent = '';
        showArea.classList.add('is-hide');
      }
    }

    //----- お仕事を探すトップ ダミーチェックボックスを表示
    function dummyCheckboxShow() {
       const checkboxsTemplate  = document.getElementById('js-modal-select-check-values');
       const showAreas = document.querySelectorAll('.js-modal-select-check-area');
       let showArea;

       showAreas.forEach(area => {//ダミーチェックボックスを表示するエリアをset
         if (area.getAttribute('data-modal-category-area') == modalId) {
           showArea = area;
         }
       });
       showArea.textContent = '';

       const checkboxArea = showArea.closest('.p-job-main-search__select-checks');

       if (labelArray.length != 0) {//ダミーチェックボックスを生成し該当エリアに表示
        checkboxArea.classList.remove('is-hide');

         labelArray.forEach((label, index) => {
           const clone     = checkboxsTemplate.content.cloneNode(true);
           const labelBox  = clone.querySelector('.js-modal-select-check-label');
           labelBox.textContent = label;//ラベル反映
           const dummyCheckbox  = clone.querySelector('.c-input-checkbox');
           dummyCheckbox.addEventListener('click', dummyCheck);//イベント付与
           dummyCheckbox.setAttribute('data-dummy-name', nameArray[index]);//name属性値付与

           showArea.appendChild(clone);
         });
       } else {
        checkboxArea.classList.add('is-hide');
       }

       function dummyCheck(e) {//ダミーチェックボックスの付け外し
         const target         = e.target;
         const parent         = target.closest('.c-input-checkbox');
         const dummyCheckbox  = parent.querySelector('.c-input-checkbox__input');
         const dummyName      = parent.getAttribute('data-dummy-name');
         const realCheckbox   = document.getElementsByName(dummyName).item(0);
         const changeEvent    = new Event('change');

         if (dummyCheckbox.getAttribute('data-checked')  == 'true') {
            dummyCheckbox.setAttribute('data-checked', false);
            realCheckbox.checked = false;
            realCheckbox.dispatchEvent(changeEvent);
          } else {
            dummyCheckbox.setAttribute('data-checked', true);
            realCheckbox.checked = true;
            realCheckbox.dispatchEvent(changeEvent);
         }
       }

    }

    //----- チェックボックス全てにチェックを付ける
    //----- 選択がされたタブに選択中アイコンを付ける
    selectModalChecked();

    function selectModalChecked () {

      //「全てのチェックボックス」付け外しを監視
      const allCheckboxs = document.querySelectorAll('.js-checked-all');

      allCheckboxs.forEach(checkbox => {
        checkbox.addEventListener('change', checkboxChecked1);
        checkbox.addEventListener('change', checkboxSelectIcon);
      });

      function checkboxChecked1(e) {
        const target       = e.target;
        const parent       = target.closest('.p-checkbox-list');
        const checkboxArea = parent.querySelector('.js-checked-all-area');
        const checkboxs    = checkboxArea.querySelectorAll('.c-input-checkbox__input');

        if (target.checked) {
          checkboxs.forEach(checkbox => {
            checkbox.checked = true;
            checkbox.setAttribute('data-all-checks','true');
          });
        } else {
          checkboxs.forEach(checkbox => {
            checkbox.checked = false;
            checkbox.removeAttribute('data-all-checks');
          });
        }
      }

      // チェックの付け外しを監視、「全てのチェックボックス」付け外し
      const otherCheckboxArea =  document.querySelectorAll('.js-checked-all-area');

      otherCheckboxArea.forEach(function (area) {
        const otherCheckboxs = area.querySelectorAll('.c-input-checkbox__input');
        otherCheckboxs.forEach(function (checkbox) {
          checkbox.addEventListener('change', checkboxChecked2);
          checkbox.addEventListener('change', checkboxSelectIcon);
        });
      });

      function checkboxChecked2(e) {
        const target        = e.target;
        const checkboxArea  = target.closest('.js-checked-all-area');
        const parent        = checkboxArea.closest('li');
        const checkboxIsAll = parent.querySelector('.js-checked-all');

        const checkboxs     = checkboxArea.querySelectorAll('.c-input-checkbox__input');
        let checkedFlag     = true;
        for (let i = 0; i <checkboxs.length; i++) {
          let checkbox = checkboxs[i];
          //ひとつでもチェックなしがあればfalseになる
          if (!checkbox.checked) {
            checkedFlag = false;
            break;
          }
        }

        if (!checkedFlag) {
          checkboxIsAll.checked = false;//「全てのチェックボックス」チェックなし
          checkboxs.forEach(checkbox => {//すべてのチェックボックスからdata-all-checksを削除
            checkbox.removeAttribute('data-all-checks');
          });
        } else {
          checkboxIsAll.checked = true;//「全てのチェックボックス」チェック
          checkboxs.forEach(checkbox => {//すべてのチェックボックスdata-all-checksをつける
            checkbox.setAttribute('data-all-checks','true');
          });
        }
      }

      //選択アイコン
      function checkboxSelectIcon(e) {
        const target        = e.target;
        const checkboxArea  = target.closest('.p-select-tab');
        const checkboxs     = checkboxArea.querySelectorAll('.c-input-checkbox__input');
        let checkedFlag     = false;
        for (let i = 0; i < checkboxs.length; i++) {
          let checkbox = checkboxs[i];
          //ひとつでもチェックがあればtrueになる
          if (checkbox.checked) {
            checkedFlag = true;
            break;
          }
        }

        const btnId   = checkboxArea.getAttribute('aria-labelledby');
        const thisBtn = document.getElementById(btnId);
        const icon    = thisBtn.querySelector('.c-select-icon');
        if (checkedFlag) {
          icon.classList.add('is-show');
        } else {
          icon.classList.remove('is-show');
        }
      }
    }
  }

  /* - 条件選択 件数を返す
  /* ---------------------------------*/
  function selectResultNumberLoad () {
    const area      = document.querySelector('.js-result-count-load');
    const labelBoxs = document.querySelectorAll('.js-result-count-load-label');
    const checkboxs = area.querySelectorAll('.c-input-checkbox__input');
    checkboxs.forEach(checkbox => {
      checkbox.addEventListener('change', numberLoad);
    });
    const clearBtn = document.querySelector('.js-job-search-clear');
    if (clearBtn) {
      clearBtn.addEventListener('click', clearAndReload);
    }

    numberLoad();

    //件数取得
    function numberLoad() {
      // APIで検索条件に該当する求人件数を取得
      const uri = new URL(window.location.href);
      const origin = uri.origin;
      const endpoint = '/wp-json/wp/willtec/job-count';
      const searchParams = [];
      const fwSearchInput = document.querySelector('[name="fw_search"]');
      checkboxs.forEach(checkbox => {
        if (checkbox.checked) {
          searchParams.push(checkbox.value);
        }
      });
      const params = {
        search_params: searchParams.join(','),
        fw_search: fwSearchInput ? fwSearchInput.value.trim() : ''
      };
      const urlSearchParam = new URLSearchParams(params).toString();
      fetch(origin + endpoint + '?' + urlSearchParam)
        .then(function (data) {
          return data.json();
        })
        .then(function (json) {
          labelBoxs.forEach(labelBox => {
            labelBox.textContent = json[0].number;
          });
        })
        .catch(function() {
          labelBoxs.forEach(labelBox => {
          labelBox.textContent = '0';
        })
      });
    }

    //clearBtnをクリックしたときの処理
    function clearAndReload() {
        checkboxs.forEach(checkbox => {
            // チェックボックスの状態をクリア
            checkbox.checked = false;
            // モーダル内のチェックボックスの状態をクリア
            checkbox.removeAttribute("checked");
        });
        // 件数を再度取得
        numberLoad(); 
    }
  }

  /* - サイドの固定
  /* ---------------------------------*/
  function sideFixed() {
    const side          = document.querySelector('.js-side-fixed');
    const sideHeading   = document.querySelector('.p-job-search-box__sp-top');
    const sideContent   = document.getElementById('side-job-search');
    const sideToggleBtn = document.querySelector('.p-job-search-box__sp-top-btn');
    const mainContent   = document.querySelector('.l-content-column__main');
    const header        = document.querySelector('.l-header');
    const footer        = document.querySelector('.l-footer');
    let headerHeight    = header.clientHeight;

    let sidePosition;
    calcSidePosition();

    //リサイズ
    window.addEventListener('resize', resizeWindow);
    function resizeWindow() {
      headerHeight = header.clientHeight;
      if (!deviceLS.matches) {
        sideContent.removeAttribute('aria-hidden');
        sideContent.removeAttribute('style');
        mainContent.classList.remove('is-top-padding');
      }
    }

    //スクロール
    window.addEventListener('scroll', scrollWindow);
    function scrollWindow() {
      /**
       * 大画面時にサイドバーがフッターに重ならないようにする処理
       */
      if (!deviceLS.matches) {
        /**
         * フッターとサイドバーの間のマージン
         * @type {Number}
         */
        const footerTopMargin = 50;

        /**
         * フッターのビューポートに対する相対位置の情報
         * @type {DOMRect}
         */
        const footerBounding = footer.getBoundingClientRect();

        /**
         * フッターが画面内にあるかどうか
         * @type {boolean}
         */
        let extraMargin = 0;
        if (side.previousElementSibling) {
          extraMargin = side.previousElementSibling.offsetHeight;
        }
        const footerIsInView = 0 < footerBounding.bottom && footerBounding.top < window.innerHeight + footerTopMargin + extraMargin;

        if (footerIsInView) {
          side.classList.add('is-fixed');

          /**
           * フッターの画面内のTOP位置
           * @type {Number}
           */
          const footerFixedTop = window.innerHeight - footerBounding.top;

          side.style.bottom = `${footerFixedTop + footerTopMargin + extraMargin}px`;

          return;
        }
        side.classList.remove('is-fixed');
        side.style.bottom = null;
      }

      spoScrollTop = window.pageYOffset || document.documentElement.scrollTop;
      let scrollValue = spoScrollTop;
      if (!deviceLS.matches) {
        // device-l の場合
        scrollValue += window.visualViewport.height;
      } else {
        // device-ls 以下の場合
        scrollValue += headerHeight;
      }
      if (!side.classList.contains('is-fixed')) {
        calcSidePosition();
      }

      if (sidePosition < scrollValue) {
        side.classList.add('is-fixed');
        sideHeading.classList.add('has-btn');
        sideContent.setAttribute('aria-hidden', 'true');//ここ
        if (deviceLS.matches) {
          mainContent.classList.add('is-top-padding');
        }
      } else {
        side.classList.remove('is-fixed');
        sideHeading.classList.remove('has-btn');
        sideContent.removeAttribute('aria-hidden');
        if (deviceLS.matches) {
          mainContent.classList.remove('is-top-padding');
        }
        sideContent.removeAttribute('style');
        sideToggleBtn.classList.remove('is-open');
      }
    }

    //サイドポジションの計算
    function calcSidePosition() {
      let spoRect      = side.getBoundingClientRect();
      let spoScrollTop = window.pageYOffset || document.documentElement.scrollTop;
      if (!deviceLS.matches) {
        // device-l の場合
        sidePosition = spoRect.top + spoScrollTop + side.clientHeight;
      } else {
        // device-ls 以下の場合
        sidePosition = spoRect.top + spoScrollTop;
      }
    }
  }

  /* - 求人詳細 下部固定
  /* ---------------------------------*/
  function entryFixedBottom() {
    const $entry = $('.js-entry-fixed-bottom');

    $('.l-footer').waypoint(function(direction){
      if (direction === 'up') {
        $entry.removeClass('is-hide')
      } else {
        $entry.addClass('is-hide')
      }
    }, {offset : '100%'});
  }

  /* - 検索条件のクリア
  /* ---------------------------------*/
  function jobSearchClear() {
    const clearBtn = document.querySelector('.js-job-search-clear');
    const selectIcons = document.querySelectorAll('.c-select-icon');

    clearBtn.addEventListener('click', () => {
      selectIcons.forEach(icon => {
        icon.classList.remove('is-show');
      });

      //お仕事を探す ダミーチェックボックスがあるとき
      //ダミーチェックボックスを空にする
      if (document.getElementById('js-modal-select-check-values') != null) {
        const showAreas = document.querySelectorAll('.js-modal-select-check-area');
        showAreas.forEach(area => {
          area.textContent = '';
          const checkboxArea = area.closest('.p-job-main-search__select-checks');
          checkboxArea.classList.add('is-hide');
        });
      }

      //お仕事を探す サイド職種カテゴリ 条件表示があるとき
      //条件を空にする
      if (document.querySelector('.js-modal-select-side-labels') != null) {
        const showAreas = document.querySelectorAll('.js-modal-select-side-labels');
        showAreas.forEach(area => {
          area.textContent = '';
          area.classList.add('is-hide');
        });
      }
    });
  }

  /* - お気に入りボタンの動作
  /* ---------------------------------*/
  function starBtn() {
    const starBtns = document.querySelectorAll('.js-star-btn');

    starBtns.forEach(star => {
      star.addEventListener('click', starClick);
    });

    function starClick(e) {
      const target = e.target.closest('.js-star-btn');

      let keepList = [];
      const cookies = document.cookie.split(';');
      cookies.forEach((v) => {
        const content = v.split('=');
        if (content[0].trim() === 'keep_list') {
          keepList = JSON.parse(window.atob(content[1]));
        }
      })

      if (target.classList.contains('is-active')) {
        target.classList.remove('is-active');
        if (!(target.classList.contains('-icon-star-only') || target.classList.contains('-icon-star-sp-only'))) {
          target.textContent = '気になる';
        }

        keepList = keepList.filter((v) => v !== target.id);
      } else {
        target.classList.add('is-active');
        if (!(target.classList.contains('-icon-star-only') || target.classList.contains('-icon-star-sp-only'))) {
          target.textContent = '気になる解除';
        }

        keepList = keepList.filter((v) => v !== target.id);
        keepList.unshift(target.id);
      }
      document.cookie = `keep_list=${window.btoa(JSON.stringify(keepList.slice(0, 20)))}; path=/`;
    }
  }

  function clearKeepListBtn() {
    const clearKeepListBtn = document.querySelector('.js-clear-keep-list-btn');
    clearKeepListBtn.addEventListener('click', clearKeepListClick);

    function clearKeepListClick(e) {
      document.cookie = `keep_list=${window.btoa(JSON.stringify([]))}; path=/`;
    }
  }

  /* - 同意チェック
  /* ---------------------------------*/
  function agreeCheck() {
    const agreeCheckbox = document.querySelector('.js-checked-agree');
    const submitBtn     = document.querySelector('.js-checked-btn');

    submitBtn.setAttribute('disabled', 'disabled');
    agreeCheckbox.addEventListener('change', btnShowHide);
    agreeCheckbox.dispatchEvent(new Event('change'));

    function btnShowHide(e) {
      const target  = e.target;
      if (target.checked) {
        submitBtn.removeAttribute('disabled');
      } else {
        submitBtn.setAttribute('disabled', 'disabled');
      }
    }
  }

  /* - アコーディオン
  /* ---------------------------------*/
  function accordion() {
    const $acBtn = $('.js-ac-btn');
    const $btnLS = $('.js-ac-devicels-only');//deviceLSでのアコーディオン機能

    //ロード時
    //deviceLSでのアコーディオン機能がない、
    //もしくはdeviceLSでのアコーディオン機能がありdeviceLSにmatchするならaccが走る
    if ($btnLS.length == 0 || ($btnLS.length != 0 && deviceLS.matches)) {
      $acBtn.each(function() {
        const $btn = $(this);
        //最初から開いているとき data-accopen="true"
        if ($btn.data('accopen') == true) {
          acc($btn, 'open');
        } else {
          acc($btn, 'close');
        }
      });
    }

    $acBtn.on('click', function() {
      if ($(this).hasClass('is-open')) {
        acc($(this), 'close');
      } else {
        acc($(this), 'open');
      }
    });

    function acc(ele, flag) {
      const $btn = ele;
      const $content = $('#' + $btn.attr('aria-controls'));

      if (flag == 'close') {
        $btn.removeClass('is-open').attr({
          'aria-expanded': 'false',
          'aria-label'   : '開く'
        });
        $content.slideUp(100).attr({'aria-hidden': 'true'});
      } else {
        $btn.addClass('is-open').attr({
          'aria-expanded': 'true',
          'aria-label'   : '開じる'
        });
        $content.slideDown(100).attr({'aria-hidden': 'false'});
      }
    }

    //window resize時
    window.addEventListener('resize', resizeWindow);
    function resizeWindow() {
      ariaRemove(deviceLS.matches);
    }

    let oneFlag = false;

    function ariaRemove(match) {
      if (!match) {
        oneFlag = false;
        $acBtn.each(function() {
          const $btn = $(this);
          const $content = $('#' + $btn.attr('aria-controls'));
          $content.removeAttr('aria-hidden style');//styleなどを削除
        });
      } else {
        if (!oneFlag) {
          $acBtn.each(function() {//開閉機能を付ける
            const $btn = $(this);
            if ($btn.data('accopen') == true) {
              acc($btn, 'open');
            } else {
              acc($btn, 'close');
            }
          });
          oneFlag = true;
        }
      }
    }
  }

  /* - ページトップ
  /* ---------------------------------*/
  function pagetopButton() {
    const $pagetop      = $('.l-footer-pagetop');
    const $pagetopWrap  = $('.l-footer-pagetop-wrap');
    let positionValue   = $(window).scrollTop();
    const showPosition  = 300;
    const easing        = 'swing';
    const speed         = 1200;
    let pagetopVisible;

    $pagetop.hide().addClass('is-scroll');

    if (positionValue > showPosition) {
      $pagetop.fadeIn().addClass('is-scroll');
    }

    $pagetopWrap.waypoint(function(direction){
      if (direction === 'up') {
        $pagetop.addClass('is-scroll');
      } else {
        $pagetop.removeClass('is-scroll');
      }
    }, {offset : '100%'});

    $(window).scroll(function() {
      positionValue = $(window).scrollTop();
      pagetopVisible = $pagetop.is(':visible');
      if (positionValue > showPosition) {
        if (!pagetopVisible) {
          $pagetop.fadeIn();
        }
      } else {
        if (pagetopVisible) {
          $pagetop.fadeOut();
        }
      }
    });

    $pagetop.on('click', function(event) {
      $('html,body').animate({scrollTop:0}, speed, easing);
      event.preventDefault;
    });

  }


  /* - ページ内リンクのスクロール
  /* ---------------------------------*/
  function anchorScroll() {
    let headerHeight;
    $('.js-anchor-scroll').on('click', function(){
      headerHeight = $('.l-header').height();
      let href      = $(this).attr('href');
      let target    = $(href == '#' || href == '' ? 'body' : href);
      let position  = target.offset().top - headerHeight;
      $('html,body').animate({scrollTop:position}, 600, 'swing');
    });
  }

  /* - フッター上の余白（section-boxの最後の要素に余白を付ける）
  /* ---------------------------------------------------------*/
  //last-childだとsection-boxの下にナビゲーションがあるときに対応できない
  //last-of-typeを使うと.c-section-box.-bgが最後にあるとき、
  //いちばん後にある.c-section-box.-bgと.c-sectin-boxどちらにも余白が付く
  //やむなくjsを使います
  function sectionFotterPadding() {
    const contentWrap = document.querySelector('.l-content-wrap');
    const sections = contentWrap.querySelectorAll('.c-section-box');
    const last = sections[sections.length- 1];

    last.classList.add('is-last');
  }

  /* - トップ スライドショー
  /* ---------------------------------*/
  function topSlideShow() {
    $('.js-top-slideshow').slick({
      fade: true,
      autoplaySpeed: 8000,
      autoplay: true
    });
  }

  /* - 求人詳細 スライダー
  /* ---------------------------------*/
  function threeSlider() {
    $('.js-three-slider').slick({
      infinite: true,
      slidesToShow: 3,
      slidesToScroll: 3,
      arrows: true,
      responsive: [
        {
          breakpoint: 840,
          settings: {
            slidesToShow: 2,
            slidesToScroll: 2
          }
        },
        {
          breakpoint: 520,
          settings: "unslick"
        }
      ]
    });

    //SPでslickを解除したときに残るtabindexを削除
    const slider = document.querySelector('.js-three-slider');
    const slides = slider.querySelectorAll('.p-three-slider__slide');

    window.addEventListener('resize', removeUnslick);
    function removeUnslick() {
      $('.js-three-slider').slick('resize');

      if (deviceS.matches) {
        slides.forEach(slide => {
          slide.removeAttribute('tabindex');
        });
      }
    }
  }
  
  /* - 職種別 クリッカブルエリア モーダル
  /* ---------------------------------*/
  function illustClickModal() {
    MicroModal.init({
      awaitCloseAnimation: false,
      awaitOpenAnimation: true,
      disableFocus: true,
      onShow:modal => {
        // console.log('onshow' + modal.id)
      }
    });

    //モーダルを開く
    const triggers = document.querySelectorAll('[data-modal-trigger]');
    triggers.forEach(trigger => {
      trigger.addEventListener('click', (e) => {
        const thisModalId = e.target.dataset.modalTrigger;
        MicroModal.show(thisModalId);
        document.getElementById(thisModalId).querySelector('.p-illust-modal-box__container-inner').scrollTo(0, 0);
        document.body.style.overflow = 'hidden'
      });
    })

    //閉じるボタンをclickで閉じる
    const closeBtns = document.querySelectorAll('.p-illust-modal-box__close');
    closeBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        // console.log('btn close')
        const thisModalID = document.querySelector('.js-illust-modal.is-open').getAttribute('id');
        MicroModal.close(thisModalID);
        document.body.removeAttribute('style');
      });
    })

    //外側をclickで閉じる
    const overlays = document.querySelectorAll('.p-illust-modal-box__overlay');
    overlays.forEach(overlay => {
      overlay.addEventListener('click', () => {
        // console.log('overlay close')
        const thisModalID = document.querySelector('.js-illust-modal.is-open').getAttribute('id');
        MicroModal.close(thisModalID);
        document.body.removeAttribute('style');
      });
    })

    //次へ・戻るナビ
    const nextBtn = document.querySelectorAll('.js-illust-modal_next-btn');
    const prevBtn = document.querySelectorAll('.js-illust-modal_prev-btn');
    //次へ
    nextBtn.forEach(btn => {
      btn.addEventListener('click', (e) => {
        const thisModal   = e.target.closest('.js-illust-modal');
        const thisModalID = thisModal.getAttribute('id');
        const nextModal   = thisModal.nextElementSibling;
        let nextModalID;
        if (nextModal === null) {
          nextModalID = 'box1';
        } else {
          nextModalID = nextModal.getAttribute('id');
        }
        // MicroModal.close(thisModalID);
        // MicroModal.show(nextModalID);
        MicroModal.show(nextModalID, {
          onShow:() => {
            MicroModal.close(thisModalID);
          }
        });
        document.getElementById(nextModalID).querySelector('.p-illust-modal-box__container-inner').scrollTo(0, 0);
        //overflowが削除されるときがあるので付与
        document.body.style.overflow = 'hidden';
      })
    });
    //戻る
    prevBtn.forEach(btn => {
      btn.addEventListener('click', (e) => {
        const lastModalID = document.querySelector('.js-illust-modal-area').lastElementChild.getAttribute('id');
        const thisModal   = e.target.closest('.js-illust-modal');
        const thisModalID = thisModal.getAttribute('id');
        let prevModal     = thisModal.previousElementSibling;
        let prevModalID;
        if (prevModal === null || prevModal.getAttribute('id') === null) {
          prevModalID = lastModalID;
        } else {
          prevModalID = prevModal.getAttribute('id');
        }
        MicroModal.show(prevModalID, {
          onShow:() => {
            MicroModal.close(thisModalID);
          }
        });
        // MicroModal.close(thisModalID);
        // MicroModal.show(prevModalID);
        document.getElementById(prevModalID).querySelector('.p-illust-modal-box__container-inner').scrollTo(0, 0);
        //overflowが削除されるときがあるので付与
        document.body.style.overflow = 'hidden';
      })
    });

  }

  /* - autoComplete.jsのサジェストワードリスト
  /* ---------------------------------*/

  async function checkApiStatus() {
      try {
          const response = await fetch('/wp-json/wp/v2/cpt_suggestwords');
          if (response.ok) {
              return true; // APIが有効
          } else {
              console.error(`APIエンドポイントにアクセスできません: HTTPステータスコード ${response.status}`);
              return false; // APIが無効
          }
      } catch (error) {
          console.error('APIの確認中にエラーが発生しました:', error);
          return false; // エラーが発生した場合は無効と見なす
      }
  }

  async function fetchSuggestWords() {
      const allSuggestWords = new Set();
      const perPage = 100; // 1ページあたりの件数
      const cachedWords = sessionStorage.getItem('suggestWords');

      if (cachedWords) {
          return JSON.parse(cachedWords);
      }

      try {
          // 最初のページを取得して、総件数（X-WP-Total）を確認
          const firstResponse = await fetch(`/wp-json/wp/v2/cpt_suggestwords?per_page=${perPage}&page=1&_fields=title`);
          
          if (!firstResponse.ok) {
              console.error('サジェストワードの取得に失敗しました:', firstResponse.status);
              return [];
          }

          // 総件数を取得
          const totalItems = parseInt(firstResponse.headers.get('X-WP-Total'), 10);
          const maxPages = Math.ceil(totalItems / perPage);

          const requests = [];
          for (let page = 1; page <= maxPages; page++) {
              requests.push(
                  fetch(`/wp-json/wp/v2/cpt_suggestwords?per_page=${perPage}&page=${page}&_fields=title`)
                      .then(response => response.json())
                      .then(fetchedWords => {
                          if (Array.isArray(fetchedWords) && fetchedWords.length > 0) {
                              fetchedWords.forEach(item => allSuggestWords.add(item.title.rendered));
                          }
                      })
              );
          }

          await Promise.all(requests);

          sessionStorage.setItem('suggestWords', JSON.stringify([...allSuggestWords]));

      } catch (error) {
          console.error('サジェストワードの取得中にエラーが発生しました:', error);
      }

      return [...allSuggestWords];
  }

  async function autoCompletejsList() {

      const fwSearchInput = document.querySelector('input[name="fw_search"]');
      
      // input[name="fw_search"]が存在しない場合、処理を中断
      if (!fwSearchInput) {
          console.log('フリーワード検索欄がページに存在しません。処理を中断します。');
          return;
      }

      const isApiAvailable = await checkApiStatus();
      
      if (!isApiAvailable) {
          console.log('サジェストワードAPIが無効または利用できません。処理を中断します。');
          return;
      }

      const suggestWords = await fetchSuggestWords();

      if (suggestWords.length === 0) {
          console.error('サジェストワードが取得できませんでした。');
          return;
      }

      const autoCompleteJS = new autoComplete({
          data: {
              src: suggestWords,
              cache: true,
          },
          resultItem: {
              highlight: true
          },
          events: {
              input: {
                  selection: (event) => {
                      const selection = event.detail.selection.value;
                      autoCompleteJS.input.value = selection;
                  }
              }
          },
      });
  }

  /* 実行
  /* ---------------------------------*/
  document.addEventListener('DOMContentLoaded', function() {
    $('a[target="_blank"]').attr('rel', 'noopener noreferrer');

    headerNavigation();

    tabPanel();
    tabPanel2();

    if (document.querySelector('.js-select-modal-open') != null) {
      selectModal();
    }

    if (document.querySelector('.js-result-count-load') != null) {
      selectResultNumberLoad();
    }

    if (document.querySelector('.js-side-fixed') != null) {
      sideFixed();
    }

    if (document.querySelector('.js-entry-fixed-bottom') != null) {
      entryFixedBottom();
    }

    if (document.querySelector('.js-job-search-clear') != null) {
      jobSearchClear();
    }

    if (document.querySelector('.js-star-btn') != null) {
      starBtn();
    }

    if (document.querySelector('.js-clear-keep-list-btn') != null) {
      clearKeepListBtn();
    }

    if (document.querySelector('.js-checked-agree') != null) {
      agreeCheck();
    }

    accordion();
    pagetopButton();
    anchorScroll();

    if (document.querySelector('.c-section-box') != null) {
      sectionFotterPadding();
    }

    topSlideShow();

    if (document.querySelector('.js-three-slider') != null) {
      threeSlider();
    }

    if (document.querySelector('.js-illust-modal') != null) {
      illustClickModal();
    }

    autoCompletejsList();

  });
}(jQuery));

$(function () {
    const deviceLS = window.matchMedia('(max-width: 1100px)');
    
    var $fixedBtns = $('.js_fixedBtns');
    var $footer = $('.l-footer__bottoms2');
    var isHidden = false;

    function toggleFixedBtns() {
      // deviceLS以上（=1100pxより広い場合）は何もしない
      if (!deviceLS.matches) {
        return;
      }
        
      if ($footer.length === 0) return;

      var windowBottom = $(window).scrollTop() + $(window).height();
      var footerTop = $footer.offset().top;

      if (windowBottom >= footerTop) {
        if (!isHidden) {
          $fixedBtns.stop(true, true).fadeOut(200);
          isHidden = true;
        }
      } else {
        if (isHidden) {
          $fixedBtns.stop(true, true).fadeIn(200);
          isHidden = false;
        }
      }
    }

    $(window).on('scroll resize', toggleFixedBtns);
    toggleFixedBtns(); // 初回実行

    // cta-modal-media表示用
    let modalShown = false;
    function showMyModal() {
      if (!modalShown) {
        MicroModal.show('cta-modal-media', {
          disableScroll: true,
            awaitCloseAnimation: true
        });
        modalShown = true;
      }
    }
  
    // 50%以上スクロールで発火
    $(window).on('scroll', function() {
      if (modalShown) return;
      const scrollTop = $(window).scrollTop();
      const docHeight = $(document).height() - $(window).height();
      if (docHeight > 0 && scrollTop / docHeight >= 0.5) {
        showMyModal();
      }
    });
  
    // 20秒後に発火
    setTimeout(showMyModal, 20000);
});