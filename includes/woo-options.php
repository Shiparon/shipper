<?php
// Meta-Box Generator
// How to use: $meta_value = get_post_meta( $post_id, $field_id, true );
// Example: get_post_meta( get_the_ID(), "my_metabox_field", true );
class ShipperAdvancedOptionsMetabox
{
    private $screens = ["shop_order"];

    private $fields = [
        [
            "label" => "Nom",
            "id" => "nom",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Gouvernerat",
            "id" => "gouvernerat",
            "type" => "select",
            "options" => [
                "Ariana",
                "Béja",
                "Ben Arous",
                "Bizerte",
                "Gabès",
                "Gafsa",
                "Jendouba",
                "Kairouan",
                "Kasserine",
                "Kébili",
                "La Manouba",
                "Le Kef",
                "Mahdia",
                "Médenine",
                "Monastir",
                "Nabeul",
                "Sfax",
                "Sidi Bouzid",
                "Siliana",
                "Sousse",
                "Tataouine",
                "Tozeur",
                "Tunis",
                "Zaghouan",
            ],
            "default" => [],
        ],
        [
            "label" => "Ville",
            "id" => "ville",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Addresse",
            "id" => "adresse",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Tel",
            "id" => "tel",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Tel 2",
            "id" => "tel2",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Désignation",
            "id" => "designation",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Article",
            "id" => "article",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Nombre d'articles",
            "id" => "nb_article",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Prix",
            "id" => "prix",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Message",
            "id" => "msg",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Échange",
            "id" => "echange",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "Nbr Échange",
            "id" => "nb_echange",
            "type" => "text",
            "default" => "",
        ],
        [
            "label" => "",
            "value" => "Save & Submit",
            "id" => "submit_form_data",
            "type" => "button",
            "default" => "",
        ],
        [
            "label" => "Export",
            "value" => "",
            "id" => "shipper_export_btn",
            "type" => "href",
            "default" => "",
        ]
    ];

    public function __construct()
    {
        add_action("add_meta_boxes", [$this, "add_meta_boxes"]);
        add_action("save_post", [$this, "save_fields"]);
        add_action('wp_ajax_shipper_submit_form_data', [$this, 'shipper_submit_form_data']);
    }

    public function add_meta_boxes()
    {
        foreach ($this->screens as $s) {
            add_meta_box(
                "ShipperAdvancedOptions",
                __("Shipper Advanced Options", "shipper"),
                [$this, "meta_box_callback"],
                $s,
                "normal",
                "default"
            );
        }
    }

    public function meta_box_callback($post)
    {
        wp_nonce_field("AdvancedOptions_data", "AdvancedOptions_nonce");
        $this->field_generator($post);
    }

    public function field_generator($post)
    {
        $output = "";
        $order = new WC_Order( $post->ID );

        if ($order) {
            $exportUrl = get_post_meta($post->ID, 'shipper_order_export_url', true);
            foreach ($this->fields as $field) {
                $label =
                    '<label for="' .
                    $field["id"] .
                    '">' .
                    $field["label"] .
                    "</label>";
                $meta_value = get_post_meta($post->ID, $field["id"], true);
                if (empty($meta_value)) {
                    if ($field["id"] === "prix") {
                        $field["default"] = $order->total;
                    }
                    if ($field["id"] === "nom") {
                        $field["default"] = $order->get_billing_first_name() . ' ' . $order->get_billing_last_name();
                    }
                    if ($field["id"] === "adresse") {
                        $field["default"] = $order->get_billing_address_1();
                    }
                    if ($field["id"] === "tel") {
                        $field["default"] = $order->get_billing_phone();
                    }
                    if ($field["id"] === "ville") {
                        $field["default"] = $order->get_billing_city();
                    }
                    if ($field["id"] === "article" || $field["id"] === "designation") {
                        $field["default"] = get_option("shipper_options")[
                            "default_product_title"
                        ];
                    }
                    if ($field["id"] === "nb_article") {
                        $field["default"] = $order->get_item_count();
                    }
                    if ($field["id"] === "href") {
                        $field["value"] = $exportUrl;
                        $field["default"] = $exportUrl;
                    }
                    if (isset($field["default"])) {
                        $meta_value = $field["default"];
                    }
                }
                switch ($field["type"]) {
                    case "select":
                        $input = sprintf(
                            '<select id="%s" name="%s" %s>',
                            $field["id"],
                            $field["id"],
                            isset($exportUrl) && !empty($exportUrl) ? 'disabled' : '',
                        );
                        foreach ($field["options"] as $key => $value) {
                            $field_value = !is_numeric($key) ? $key : $value;
                            $input .= sprintf(
                                '<option %s value="%s">%s</option>',
                                $meta_value === $field_value ? "selected" : "",
                                $field_value,
                                $value
                            );
                        }
                        $input .= "</select>";
                        break;

                    case "button":
                        $label = '';
                        $input = sprintf(
                            '<button id="%s" type="%s" class="button button-primary calculate-action" %s>%s</button>',
                            $field["id"],
                            $field["type"],
                            isset($exportUrl) && !empty($exportUrl) ? 'disabled' : '',
                            $field["value"]
                        );
                        break;
                    case "href":
                        $label = '';
                        $input = sprintf(
                            '<a id="%s" href="%s" target="_blank" class="button button-primary export-action" %s>%s</a>',
                            $field["id"],
                            $exportUrl,
                            isset($exportUrl) && !empty($exportUrl) ? '' : 'disabled',
                            $field["label"]
                        );
                        break;

                    default:
                        $input = sprintf(
                            '<input %s id="%s" name="%s" type="%s" value="%s" %s>',
                            $field["type"] !== "color"
                                ? 'style="width: 100%"'
                                : "",
                            $field["id"],
                            $field["id"],
                            $field["type"],
                            $meta_value,
                            isset($exportUrl) && !empty($exportUrl) ? 'disabled' : '',
                        );
                }
                $output .= $this->format_rows($label, $input, $field["type"]);
            }
            ob_start();
            echo '<table class="form-table"><tbody>' .
                $output .
                "</tbody></table>";
                ?>
                <script>
                    ( function() {
                        const $ = jQuery;
                        $('#submit_form_data').click((e) => {
                            e.preventDefault();
                            $('#submit_form_data').attr('disabled', true);
                            const form = $('#ShipperAdvancedOptions').find('input:not([type="hidden"]), select, textarea');
                            let formData = form.serializeArray();
                            formData.push({name: 'action', value: 'shipper_submit_form_data'});
                            formData.push({name: 'nonce', value: $('#AdvancedOptions_nonce').val()});
                            formData.push({name: 'post_id', value: <?php echo $post->ID; ?>});

                            $.ajax({
                                url: "<?php echo admin_url( 'admin-ajax.php' ); ?>",
                                method: 'POST',
                                data: formData,
                                success: function(response) {
                                    if(response.success) {
                                        form.attr('disabled', false);
                                        $('#shipper_export_btn').attr('disabled', false).attr('href', response.data.lien);
                                    } else {
                                        alert(response.data);
                                    }
                                    $('#submit_form_data').attr('disabled', false);
                                },
                                error: function() {
                                    alert('An error occurred');
                                    $('#submit_form_data').attr('disabled', false);
                                }
                            });
                        });
                    } )();
                </script>
                <?php
        }
    }

    public function format_rows($label, $input, $fieldType)
    {
        if ($fieldType !== 'button' && $fieldType !== 'href') {
            return '<div style="margin-top: 10px;"><strong>' .
                $label .
                "</strong></div><div>" .
                $input .
            "</div>";
        }
        return $input;
    }

    public function save_fields($post_id)
    {
        if (!isset($_POST["AdvancedOptions_nonce"])) {
            return $post_id;
        }
        $nonce = $_POST["AdvancedOptions_nonce"];
        if (!wp_verify_nonce($nonce, "AdvancedOptions_data")) {
            return $post_id;
        }
        if (defined("DOING_AUTOSAVE") && DOING_AUTOSAVE) {
            return $post_id;
        }
        foreach ($this->fields as $field) {
            if (isset($_POST[$field["id"]])) {
                switch ($field["type"]) {
                    case "email":
                        $_POST[$field["id"]] = sanitize_email(
                            $_POST[$field["id"]]
                        );
                        break;
                    case "text":
                        $_POST[$field["id"]] = sanitize_text_field(
                            $_POST[$field["id"]]
                        );
                        break;
                }
                update_post_meta($post_id, $field["id"], $_POST[$field["id"]]);
            } elseif ($field["type"] === "checkbox") {
                update_post_meta(
                    $post_id,
                    $field["shipper_order_meta"]["id"],
                    "0"
                );
            }
        }
    }


    public function shipper_submit_form_data() {
        if ( !isset($_POST['nonce']) || ! wp_verify_nonce( $_POST['nonce'], 'AdvancedOptions_data' ) ) {
            wp_send_json_error( 'Nonce verification failed' );
        }

        $api_url = get_option("shipper_options")["shipper_base_url"];

        $body = $_POST;
        unset($body['action']);
        unset($body['nonce']);
        unset($body['post_id']);

        $response = wp_remote_post($api_url, [
            'method'      => 'POST',
            'timeout'     => 45,
            'redirection' => 5,
            'httpversion' => '1.0',
            'blocking'    => true,
            'headers'     => [],
            'body'        => $body,
            'cookies'     => []
        ]);

        if ( is_wp_error( $response ) ) {
            wp_send_json_error( $response->get_error_message() );
        } else {
            $body = wp_remote_retrieve_body( $response );
            $data = json_decode( $body );

            if ( $data && isset($data->lien) ) {
                if(isset($_POST['post_id'])){
                    update_post_meta( $_POST['post_id'], 'shipper_order_export_url', $data->lien );
                }
                wp_send_json_success( ['lien' => $data->lien] );
            } else {
                wp_send_json_error( 'Invalid response from API' );
            }
        }
    }
}

if (class_exists("ShipperAdvancedOptionsMetabox")) {
    new ShipperAdvancedOptionsMetabox;
}