import './bootstrap';

let table;

$(document).ready(function () {
    $('form').on('submit:not(.withoutLoading)', function () {
        let $form = $(this);
        let $submitBtn = $form.find('button[type="submit"]');

        $form.find('input:not([name="_token"]), button').prop('readonly', true).addClass("disabled");

        $submitBtn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + $submitBtn.text());

        $form.addClass('loading');
    });

    const DeleteModel = document.getElementById('delete')

    const RestoreModel = document.getElementById('restore')

    if (DeleteModel) {

        DeleteModel.addEventListener('show.bs.modal', function (e) {
            $("#delete").find('.delete_form').attr('action', $(e.relatedTarget).data('href'));
        });

        RestoreModel.addEventListener('show.bs.modal', function (e) {
            $("#restore").find('.restore_form').attr('action', $(e.relatedTarget).data('href'));
        });
    }

    function showSpinner(el) {
        el.find('#overlay').addClass("overlay overlay-block");
        el.find('#data').html('<div class="overlay-layer bg-dark-o-10"><div class="spinner-border"></div></div>');
        el.find('button[type="submit"]').attr('data-kt-indicator', 'on');
    }

    function hideSpinner(el) {
        el.find('#overlay').removeClass("overlay overlay-block");
        el.find('#data').html('');
        el.find('button[type="submit"]').attr('data-kt-indicator', 'off');
        el.find('button[type="submit"]').attr('disabled', false);
    }

    $('#delete .delete_form').submit(function (e) {
        e.preventDefault();
        let form = $(this);
        let action = form.attr('action');
        $.ajax({
            url: action, type: 'POST', data: form.serialize(), beforeSend: function () {
                showSpinner(form)
            }, success: function success(result) {
                hideSpinner(form);
                $('#delete').modal('hide');
                $("#datatables").DataTable().ajax.reload();
                if (result.ok) {
                    Toastify({
                        text: result.message,
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#28a745",
                        className: "success",
                        close: true,
                        stopOnFocus: true
                    }).showToast();
                } else {
                    Toastify({
                        text: result.message,
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#dc3545",
                        className: "error",
                        close: true,
                        stopOnFocus: true
                    }).showToast();
                }
            }, error: function error(response) {
                $('#delete').modal('hide');
                Toastify({
                    text: response.responseJSON.message,
                    duration: 5000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#dc3545",
                    className: "error",
                    close: true,
                    stopOnFocus: true
                }).showToast();
                hideSpinner(form);
            }
        });
    });

    $('#restore .restore_form').submit(function (e) {
        e.preventDefault();
        let form = $(this);
        let action = form.attr('action');
        $.ajax({
            url: action, type: 'POST', data: form.serialize(), beforeSend: function () {
                showSpinner(form)
            }, success: function success(result) {
                hideSpinner(form);
                $('#restore').modal('hide');
                $("#datatables").DataTable().ajax.reload();
                if (result.ok) {
                    Toastify({
                        text: result.message,
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#28a745",
                        className: "success",
                        close: true,
                        stopOnFocus: true
                    }).showToast();
                } else {
                    Toastify({
                        text: result.message,
                        duration: 5000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "#dc3545",
                        className: "error",
                        close: true,
                        stopOnFocus: true
                    }).showToast();
                }
            }, error: function error(response) {
                $('#restore').modal('hide');
                Toastify({
                    text: response.responseJSON.message,
                    duration: 5000,
                    gravity: "top",
                    position: "right",
                    backgroundColor: "#dc3545",
                    className: "error",
                    close: true,
                    stopOnFocus: true
                }).showToast();
                hideSpinner(form);
            }
        });
    });


});
