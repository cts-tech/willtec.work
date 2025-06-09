/*
-----------------------------
 - form.js
-----------------------------
*/
(function ($) {
  const deviceLS = window.matchMedia('(max-width: 1100px)');
  const deviceM = window.matchMedia('(max-width: 840px)');
  const deviceS = window.matchMedia('(max-width: 520px)');

  /* エラーフィールドに色をつける
  /* ---------------------------------*/
  function errorField() {
    const formTable = document.querySelector('.c-form-table');
    const errorTexts = formTable.querySelectorAll('.error');

    errorTexts.forEach(text => {
      const parent = text.closest('td');
      let field;

      if (parent.querySelector('.c-input-textbox') != null) {
        field = parent.querySelector('.c-input-textbox');
      } else if (parent.querySelector('.c-input-select') != null) {
        field = parent.querySelector('.c-input-select');
      }
      field.classList.add('error-field');
    });
  }

  /* 郵便番号の住所自動入力
  /* ---------------------------------*/
  function postCode() {
    //MWフォームのときclassをJSで付与する
    if (document.querySelector('.mw_wp_form_input') != null) {
      const form = document.querySelector('.mw_wp_form_input');
      form.classList.add('h-adr');
    }
  }

  /* 自動ふりがな
  /* ---------------------------------*/
  function kana() {
    $.fn.autoKana('input[name="namae"] ', 'input[name="kana"]');
    $.fn.autoKana('input[name="namae2"] ', 'input[name="kana2"]');
    $.fn.autoKana('input[data-furigana-in="address"] ', 'input[data-furigana-out="address"]');
    $.fn.autoKana('input[data-furigana-in="address2"] ', 'input[data-furigana-out="address2"]');
  }

  /* ファイル選択ボタン
  /* ---------------------------------*/
  function fileSelectBtn() {
    const designBtns = document.querySelectorAll('.js-file-btn');
    const deleteBtns = document.querySelectorAll('.js-file-del-btn');

    designBtns.forEach(designBtn => {
      const parent = designBtn.closest('.c-input-file');
      const inputFile = parent.querySelector('input');
      const deletebtn = parent.querySelector('.js-file-del-btn');
      const fileNameWrap = parent.querySelector('.c-input-file__name');

      //buttonをclick →　fileボタンclick
      designBtn.addEventListener('click', () => {
        inputFile.click();
      });

      //ファイル名を出力し、削除ボタンを出す
      inputFile.addEventListener('change', e => {
        for (file of e.target.files) {
          fileNameWrap.textContent = file.name;
        }
        designBtn.classList.add('-hide');
        deletebtn.classList.remove('-hide');
      });
    });

    //削除ボタン
    deleteBtns.forEach(deleteBtn => {
      deleteBtn.addEventListener('click', e => {
        const parent = e.target.closest('.c-input-file');
        const inputFile = parent.querySelector('input');
        const designBtn = parent.querySelector('.js-file-btn');
        const fileNameWrap = parent.querySelector('.c-input-file__name');

        inputFile.value = '';
        inputFile.dispatchEvent(new Event('change'));
        fileNameWrap.textContent = '';
        designBtn.classList.remove('-hide');
        e.target.classList.add('-hide');
      });
    });
  }

  /* - 学歴・職歴の追加
  /* ---------------------------------*/
  function addBlocks() {
    //テンプレート定義
    const wrap1 = document.getElementById('js-add-block-wrap1');
    const template1 = document.getElementById('js-add-block-template1');
    const wrap2 = document.getElementById('js-add-block-wrap2');
    const template2 = document.getElementById('js-add-block-template2');
    const wrap3 = document.getElementById('js-add-block-wrap3');
    const template3 = document.getElementById('js-add-block-template3');

    blockToggle(wrap1, template1, 21, 'g'); //wrap,template,最大数,識別子
    blockToggle(wrap2, template2, 21, 's');
    blockToggle(wrap3, template3, 7, 'm');

    // --------ブロックの追加と削除 -------- //
    function blockToggle(wrap, template, max, id) {
      const blockWrap = wrap;
      const blockWrapContent = blockWrap.querySelector(
        '.js-add-block-wrap__content'
      );
      const templateData = template;
      const idlabel = id;

      let count = blockWrapContent.childElementCount;
      if (count === 0) {
        //テンプレートの複製
        const contents = templateData.content.cloneNode(true);
        blockWrapContent.appendChild(contents);

        count = count + 1;
      }

      // //テンプレートの複製
      // const contents  = templateData.content.cloneNode(true);
      // blockWrapContent.appendChild(contents);

      // let count = 1;
      let maxCount = max - 1;

      const addBtn = blockWrap.querySelector('.js-add-block-add-btn');
      addBtn.addEventListener('click', blockAdd);
      if (count === max) {
        addBtn.classList.add('is-hide');
      }

      const blocks = blockWrapContent.querySelectorAll('.js-add-block');
      blocks.forEach(block => {
        const deleteBtn = block.querySelector('.js-add-block-delete-btn');
        deleteBtn.addEventListener('click', blockDelete);
      });

      if (count === 1) {
        const firstDeleteBtn = blockWrap.querySelector(
          '.js-add-block-delete-btn'
        );
        firstDeleteBtn.classList.add('is-hide');
      }

      // const firstDeleteBtn = blockWrap.querySelector('.js-add-block-delete-btn');
      // firstDeleteBtn.classList.add('is-hide');
      // firstDeleteBtn.addEventListener('click', blockDelete);

      nameValue();

      //---ブロック追加
      function blockAdd() {
        blockWrapContent.appendChild(templateData.content.cloneNode(true));
        const lastBlock = blockWrapContent.lastElementChild; //いま追加したブロック
        lastBlock
          .querySelector('.js-add-block-delete-btn')
          .addEventListener('click', blockDelete);

        if (count == 1) {
          //ブロックが1つ以上のとき削除ボタンを表示する
          const firstDeleteBtn = blockWrapContent.querySelector(
            '.js-add-block-delete-btn'
          );
          firstDeleteBtn.classList.remove('is-hide');
        } else if (count == maxCount) {
          //最大数
          addBtn.classList.add('is-hide');
        }

        count = count + 1;
        nameValue();
      }

      //---ブロック削除
      function blockDelete(e) {
        const block = e.target.closest('.js-add-block');
        block.remove();

        if (count == 2) {
          //ブロックが1つのとき削除ボタンを隠す
          const firstDeleteBtn = blockWrapContent.querySelector(
            '.js-add-block-delete-btn'
          );
          firstDeleteBtn.classList.add('is-hide');
        } else if (addBtn.classList.contains('is-hide')) {
          addBtn.classList.remove('is-hide');
        }

        count = count - 1;
      }

      //---name値
      function nameValue() {
        const blocks = blockWrapContent.querySelectorAll('.js-add-block');
        let number = 1;

        blocks.forEach(block => {
          const el1 = block.querySelector('.js-add-block-el1');
          const el2 = block.querySelector('.js-add-block-el2');
          const el3 = block.querySelector('.js-add-block-el3');

          const naming = idlabel + '-block' + number;
          const name1 = naming + '-1';
          const name2 = naming + '-2';
          const name3 = naming + '-3';
          el1.setAttribute('name', name1);
          el2.setAttribute('name', name2);
          el3.setAttribute('name', name3);

          number = number + 1;
        });
      }
    }
  }

  /* - 証明写真トリミング
  /* ---------------------------------*/
  function idPhoto() {
    let cropper;
    const inputFile = document.querySelector('.js-idPhoto-input-file');
    const fileBtn = document.querySelector('.js-idPhoto-input-file-btn');
    const fileBtnWrap = document.querySelector('.js-idPhoto-input-file-wrap');
    const cropperArea = document.querySelector('.js-idPhoto-cropper');
    const cropImage = document.getElementById('crop-img');
    const resultImage = document.getElementById('result-img');
    const cropBtn = document.getElementById('crop-btn');
    const previewDelBtn = document.querySelector('.js-idPhoto-preview-delete');
    const resultDelBtn = document.querySelector('.js-idPhoto-result-delete');

    const resultImageBase64 = document.querySelector('.js-result-img-base64');

    fileBtn.addEventListener('click', e => {
      inputFile.click();
    });

    inputFile.addEventListener('change', function (e) {
      if (e.target.value != null) {
        fileBtnWrap.classList.add('-hide');
        cropperArea.classList.remove('-hide');
        previewDelBtn.classList.remove('-hide');
      }
      const fReaderForURI = new FileReader();
      fReaderForURI.readAsDataURL(e.target.files[0]);

      fReaderForURI.onload = () => {
        //cropper
        cropImage.src = String(fReaderForURI.result);
        cropper = new Cropper(cropImage, {
          viewMode: 2,
          aspectRatio: 3 / 4,
          movable: false,
          rotatable: false,
          scalable: false,
          zoomOnWheel: false,
        });
        //切り抜いて結果画像に表示する
        cropBtn.removeAttribute('disabled');
        cropBtn.addEventListener('click', function () {
          const resultImg = cropper.getCroppedCanvas();
          const resultImgUrl = resultImg.toDataURL();
          resultImage.src = resultImgUrl;
          resultDelBtn.classList.remove('-hide');
          //base64をBlob
          resultImg.toBlob(function (imgBlob) {
            const croppedImgFile = new File([imgBlob], resultImgUrl, {
              type: 'image/png',
            }); //File化
            const dt = new DataTransfer();
            dt.items.add(croppedImgFile);
            inputFile.files = dt.files;
          });

          if (resultImageBase64 !== null) {
            resultImageBase64.value = resultImgUrl;
          }
        });
      };
    });

    //--ファイルとプレビューの削除
    previewDelBtn.addEventListener('click', function () {
      cropper.destroy();
      cropImage.src = '';
      cropBtn.setAttribute('disabled', 'disabled');
      fileBtnWrap.classList.remove('-hide');
      cropperArea.classList.add('-hide');
      previewDelBtn.classList.add('-hide');
      inputFile.value = '';

      if (resultImageBase64 !== null) {
        resultImageBase64.value = '';
      }
    });

    //--結果画像を削除する
    resultDelBtn.addEventListener('click', function () {
      previewDelBtn.click();
      resultImage.src = '/assets/img/jobs/resume/input-form/photo_id_gray.png';
      resultDelBtn.classList.add('-hide');
    });
  }

  /**
   * Formタグの中のテキスト入力欄に、半角英数への自動変換を設定します
   * @returns {void}
   */
  const convertZenkakuToHankaku = () => {
    /**
     * @type {NodeList}
     */
    const textBoxes = document.querySelectorAll(
      'form input[type=text], form textarea'
    );

    textBoxes.forEach((element, index) => {
      element.addEventListener('change', e => {
        e.target.value = String(e.target.value).replace(
          /[ａ-ｚＡ-Ｚ０-９]/g,
          s => String.fromCharCode(s.charCodeAt(0) - 0xfee0)
        );
      });
    });
  };

  /**
   * Form送信の直前に、電話番号に、数値以外を除去する自動変換を設定します。
   * @returns {void}
   */
  const sanitizeTelephoneBeforSubmit = () => {
    /**
     * 電話番号のインプット要素のリスト
     * @type {NodeListOf<Element>}
     */
    const telephoneElems = document.querySelectorAll(
      'input[type=text].js-telephone-number'
    );

    if (telephoneElems.length === 0) {
      // リストが空ならなにもしない
      return;
    }

    /**
     * フォーム要素
     * @type {Element}
     */
    const formElem = telephoneElems[0].closest('form');

    // 送信直前のイベント
    formElem.addEventListener('formdata', e => {
      telephoneElems.forEach((telephoneElem) => {
        // 半角数字以外を空文字に置換
        const sanitized = String(telephoneElem.value).replace(/[^0-9]/g, '');

        // 除去したものを再設定
        e.formData.set(telephoneElem.name, sanitized);
      });
    });
  };

  /**
   * 共通フォームバリデーション設定
   *
   * usage: rule の設定は以下のように data attribute にて行います
   *        ex) <input type="text" data-rule-required="true">
   *
   * @returns {void}
   */
  const commonFormValiation = () => {
    // Form要素にバリデーションを設定
    $('.js-form-validation').validate({
      debug: false,

      // 無視するセレクター
      ignore: '', // デフォルトでは :hidden が無視されるのでそれを解除

      // エラー文言を囲む要素
      errorElement: 'span',

      // エラー文言を囲む要素に与えるCSSクラス ※この場合<span class=error>エラー文言</span>となる
      errorClass: 'error',

      // エラー発生時の設定：メッセージと入力欄で別のCSSクラスを付加するための設定
      highlight: (element, errorClass) => {
        // element は入力欄のこと
        // errorClass は数行上のオプションで設定しているCSSクラスのこと
        $(element).removeClass(errorClass);
        $(element).addClass('error-field');
      },

      // エラーでがなくなった場合の設定
      unhighlight: (element, errorClass) => {
        // highlight で付加したCSS
        $(element).removeClass('error-field');
      },

      // Submit する前であっても focusout/blur 時に validation を実行する ( Eager Validation )
      onfocusout: element => {
        $(element).valid();
      },

      // エラー文言の表示位置の指定
      errorPlacement: (error, element) => {
        console.log(error);

        // エラー文言の表示位置が指定されている場合
        const errorPlacementClass = element.data('error-placement');
        console.log(errorPlacementClass);
        if (errorPlacementClass) {
          element.closest(errorPlacementClass).append(error);
          return;
        }

        // インプットグループ対応
        // ラジオのインプット群とファイルのインプット群
        if (
          element.is('input[type=radio]') ||
          element.is('input[type=file].js-upload-required')
        ) {
          console.log('radio or file', error);
          error.insertAfter(element.parents('.js-input-group'));
        } else {
          // 通常のインプット
          console.log('other', error);
          error.insertAfter(element);
        }
      },
    });

    // バリデーターに独自ルール、電話番号のルールを追加
    $.validator.addMethod(
      'tel',
      /**
       * 電話番号の書式チェック
       * @param {string}} value
       * @param {Element} element
       * @returns {boolean} validation error if false
       */
      (value, element) => {
        /**
         * @fixme 090(11112222 のような半開きのカッコなどもOKとなってしまうのが見た目上どうなのか問題がある。<br>※ただし、submit時に数字以外は無視するようにしているのでサーバーには数字しか飛ばない
         */
        return /^0(\d{1}[-(]?\d{4}|\d{2}[-(]?\d{3}|\d{3}[-(]?\d{2}|\d{4}[-(]?\d{1}|[5789]0[-(]?\d{4})[-)]?\d{4}$|^$/.test(
          value
            .replace(/[━‐―－\-ー]/gi, '-')
            .replace(/[（]/gi, '(')
            .replace(/[）]/gi, ')')
        );
      },
      '正しい電話番号を入力してください。'
    );

    // バリデーターに独自ルール、ひらがな（とスペース）のルールを追加
    $.validator.addMethod(
      'hiragana',
      /**
       * ひらがなチェック用のバリデーション関数
       * @param {string} value
       * @param {Element} element
       * @returns {boolean} validation error if false
       */
      (value, element) => {
        return /^[\u3041-\u3096\s]*$/.test(value); // false でエラー
      },
      'ひらがなを入力してください。'
    );

    // バリデーターに独自ルール、ファイルアップロード用を追加
    $.validator.addMethod(
      'upload-required',
      /**
       * ファイルがアップロード準備状態かのバリデーション関数
       * @param {string} value
       * @param {Element} element
       * @returns {boolean} validation error if false
       */
      (value, element) => {
        const name = element.getAttribute('name');
        const inputs = document.querySelectorAll(`[name="${name}"]`);

        // 同じ名前属性を持つもののファイルサイズをすべて合算
        let totalsize = 0;
        inputs.forEach(input => {
          totalsize += Number(input.getAttribute('filesize'));
        });

        console.log('validator total size ', totalsize);
        // 総合のファイルサイズが ０ 以上であるか
        return totalsize > 0; // false でエラー
      },
      'アップロードは必須です。'
    );

    const fileElems = document.querySelectorAll(
      'input[type=file].js-upload-required'
    );
    fileElems.forEach((elem, index) => {
      elem.addEventListener('change', e => {
        const files = Array.from(e.target.files);
        let totalsize = 0;
        files.map(file => {
          totalsize += file.size;
        });
        elem.setAttribute('filesize', totalsize);
        console.log('total filesize', totalsize);
      });
    });
  };

  const preventDupedSubmit = () => {
    const submitButtons = document.querySelectorAll('.js-prevent-duped-submit');

    submitButtons.forEach((elem, index) => {
      elem.addEventListener('click', e => {
        if (e.target.dataset.disabled === 'true') {
          e.preventDefault();
        } else {
          e.target.dataset.disabled = 'true';
        }
      });
    });
  }

  const confirmFormControl = () => {
    const confirmForm = document.querySelector('.js-resume-input-form-confirm');
    const submitButton = document.querySelector('.js-submit-btn');
    const backButton = document.querySelector('.js-back-btn');
    const submitBtnNameInput = document.querySelector('.js-submit-btn-name');

    if (submitButton && submitBtnNameInput) {
      submitButton.addEventListener('click', () => {
        submitBtnNameInput.value = 'btn_submit';
      })
    }
    if (backButton && submitBtnNameInput) {
      backButton.addEventListener('click', () => {
        submitBtnNameInput.value = 'btn_back';
      })
    }

    confirmForm.addEventListener('submit', () => {
      if (submitButton && submitBtnNameInput.value === 'btn_submit') {
        submitButton.disabled = true;
      }
    });
  }

  /* 実行
  /* ---------------------------------*/
  document.addEventListener('DOMContentLoaded', function () {
    errorField();
    kana();
    postCode();
    fileSelectBtn();
    convertZenkakuToHankaku();

    if (document.querySelector('.js-telephone-number') != null) {
      sanitizeTelephoneBeforSubmit();
    }

    if (document.querySelector('.js-add-block-add-btn') != null) {
      addBlocks();
    }

    if (document.querySelector('.js-idPhoto-cropper') != null) {
      idPhoto();
    }

    // 共通 Form のバリデーション設定
    if (document.querySelector('.js-form-validation') != null) {
      commonFormValiation();
    }

    // 送信ボタン
    if (document.querySelector('.js-resume-input-form-confirm') != null) {
      confirmFormControl();
    }

    // 送信ボタンの多重押下禁止制御
    if (document.querySelector('.js-prevent-duped-submit') != null) {
      preventDupedSubmit();
    }
  });
})(jQuery);
