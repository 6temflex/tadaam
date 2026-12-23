<?php
/**
 * The class for extra field taxonomy
 *
 * @link       http://www.6tem9.com
 * @since      1.0.0
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 */

/**
 * Defines the creation of extra fields taxonomy
 *
 * @package    6tem9pcn
 * @subpackage 6tem9pcn/includes
 * @author     6tem9 <contact@6tem9.com>
 */

class PCN6tem9_extraFieldsTaxonomy 
{

    /**
     * The slug of the taxonomy
     *
     * @since    1.0.0
     * @access   public
     * @var      string    $taxonomy    The slug used to identify taxonomy.
     */
    public $taxonomy;

    /**
     * The name of the extra field
     *
     * @since    1.0.0
     * @access   public
     * @var      string    $name    The extra field name.
     */
    public $name;

    /**
     * The label of the extra field
     *
     * @since    1.0.0
     * @access   public
     * @var      string    $label    The label of the extra field.
     */
    public $label;

    /**
     * The description of the extra field
     *
     * @since    1.0.0
     * @access   public
     * @var      string    $description    The description of the extra field.
     */
    public $description;

    /**
     * Add taxonomies field
     *
     * @since    1.0.0
     */
    function __construct( $tabArg ) 
    {

        $tabDefautArg = array(
            'name' => 'extra field',
            'label' => 'Extra field',
            'description' => ''
        );

        $tabArgFinal = array_replace( $tabDefautArg, $tabArg );

        $this->taxonomy = $tabArgFinal['slugtaxonomy'];
        $this->name = $tabArgFinal['name'];
        $this->label = $tabArgFinal['label'];
        $this->description = $tabArgFinal['description'];

        // Add extra field(s) to the taxonomy
        add_action( $this->taxonomy . '_edit_form_fields', array( $this, 'extraEditTaxFields' ), 10, 1 );
        add_action( $this->taxonomy . '_add_form_fields', array( $this, 'extraAddTaxFields' ), 10, 1 );
        add_action( 'add_' . $this->taxonomy, array( $this, 'saveExtraTaxonomyFields' ), 10, 1 );
        add_action( 'edit_' . $this->taxonomy, array( $this, 'saveExtraTaxonomyFields' ), 10, 1 );
        add_filter( 'delete_' . $this->taxonomy, array( $this, 'removeExtraTaxonomyFields' ) );
        add_filter( 'manage_' . $this->taxonomy. '_custom_column', array( $this, 'contentExtraTaxonomyFields' ), 10, 3 );
        add_filter( 'manage_edit-' . $this->taxonomy. '_columns', array( $this, 'columnsExtraTaxonomyFields' ) );
    }

    /**
     * Html field for edit form
     *
     * @since    1.0.0
     * @param   object  $tag    Curent item taxonomy
     */
    public function extraEditTaxFields( $tag ) 
    {
        if ( isset( $tag ) && is_object( $tag ) ) 
        {
            $idTaxonomy = $tag->term_id;
            $termMeta = get_option( "taxonomy_$idTaxonomy" );
        }
?>
        <tr class="form-field">
            <th scope="row" valign="top"><label for="<?php echo $this->name; ?>"><?php echo $this->label; ?></label></th>
            <td>
                <input type="text" name="termMeta[<?php echo $this->name; ?>]" id="termMeta[<?php echo $this->name; ?>]" value="<?php echo isset($termMeta) && esc_attr($termMeta[$this->name]) ? esc_attr($termMeta[$this->name]) : ''; ?>">
                <p class="description"><?php echo $this->description; ?></p>
            </td>
        </tr>
<?php
    }

    /**
     * Html field for add form
     *
     * @since    1.0.0
     * @param   object  $tag    Curent item taxonomy
     */
    public function extraAddTaxFields( $tag ) 
    {
        if ( isset($tag) && is_object($tag) ) 
        {
            $idTaxonomy = $tag->term_id;
            $termMeta = get_option( "taxonomy_$idTaxonomy" );
        }
?>
        <div class="form-field">
            <label for="<?php echo $this->name; ?>"><?php echo $this->label; ?></label>
            <input type="text" name="termMeta[<?php echo $this->name; ?>]" id="termMeta[<?php echo $this->name; ?>]" value="<?php echo isset($termMeta) && esc_attr($termMeta[$this->name]) ? esc_attr($termMeta[$this->name]) : ''; ?>">
            <p class="description"><?php echo $this->description; ?></p>
        </div>
<?php
    }

    /**
     * Save field
     *
     * @since    1.0.0
     * @param   int  $term_id    Identifiant of curent item taxonomy
     */
    public function saveExtraTaxonomyFields( $term_id ) 
    {
        if ( isset($_POST['termMeta']) ) 
        {
            $termMeta = get_option( "taxonomy_$term_id" );
            $tabCatKey = array_keys( $_POST['termMeta'] );

            foreach ( $tabCatKey as $key ) 
                if ( isset($_POST['termMeta'][$key]) ) 
                    $termMeta[$key] = $_POST['termMeta'][$key];

            update_option( "taxonomy_$term_id", $termMeta );
        }
    }

    /**
     * Remove extra field after a term is deleted
     *
     * @since    1.0.0
     * @param   int  $term_id    Identifiant of curent item taxonomy
     */
    public function removeExtraTaxonomyFields( $term_id ) 
    {
        $termMeta = get_option( "taxonomy_$term_id" );
        unset( $termMeta[$term_id] );
        update_option( "taxonomy_$term_id", $termMeta );
    }

    /**
     * Remove extra field after a term is deleted
     *
     * @since    1.0.0
     * @param   int  $term_id    Identifiant of curent item taxonomy
     */
    public function columnsExtraTaxonomyFields( $theme_columns ) 
    {
        $theme_columns[$this->name] = $this->label; 
        return $theme_columns;
    }

    /**
     * Display the content of extra field in admin term list
     *
     * @since    1.0.0
     * @param   string  $out    Identifiant of curent item taxonomy
     * @param   string  $column_name    Name of curent column of taxonomy
     * @param   int  $term_id    Identifiant of curent item taxonomy
     */
    public function contentExtraTaxonomyFields( $out, $column_name, $term_id ) 
    {
        $termMeta = get_option( "taxonomy_$term_id" );

        switch ( $column_name ) 
        {
            case $this->name : 
                $out .= isset($termMeta) && esc_attr($termMeta[$this->name]) ? esc_attr($termMeta[$this->name]) : '';
                break;
            default:
                break;
        }
        return $out;    
    }

}

?>