<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* invoice/show.html.twig */
class __TwigTemplate_fe81296c4b884a538b2fb19242fb6687 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->blocks = [
            'title' => [$this, 'block_title'],
            'body' => [$this, 'block_body'],
        ];
    }

    protected function doGetParent(array $context): bool|string|Template|TemplateWrapper
    {
        // line 1
        return "base.html.twig";
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "invoice/show.html.twig"));

        $this->parent = $this->load("base.html.twig", 1);
        yield from $this->parent->unwrap()->yield($context, array_merge($this->blocks, $blocks));
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

    }

    // line 3
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_title(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "title"));

        yield "Invoice #";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 3, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 3), "html", null, true);
        yield " - Invoice Management System";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    // line 5
    /**
     * @return iterable<null|scalar|\Stringable>
     */
    public function block_body(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f = $this->extensions["Symfony\\Bridge\\Twig\\Extension\\ProfilerExtension"];
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "block", "body"));

        // line 6
        yield "    <div class=\"row\">
        <div class=\"col-12\">
            <div class=\"d-flex justify-content-between align-items-center mb-4\">
                <h1>Invoice #";
        // line 9
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 9, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 9), "html", null, true);
        yield "</h1>
                <div>
                    <a href=\"";
        // line 11
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_index");
        yield "\" class=\"btn btn-secondary\">
                        <i class=\"bi bi-arrow-left\"></i> Back to List
                    </a>
                    <a href=\"";
        // line 14
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_new");
        yield "\" class=\"btn btn-primary\">
                        <i class=\"bi bi-plus-circle\"></i> New Invoice
                    </a>
                </div>
            </div>

            <div class=\"row\">
                <div class=\"col-md-6\">
                    <div class=\"card mb-4\">
                        <div class=\"card-header\">
                            <h5 class=\"mb-0\">Invoice Details</h5>
                        </div>
                        <div class=\"card-body\">
                            <table class=\"table table-borderless\">
                                <tr>
                                    <th>Invoice ID:</th>
                                    <td>";
        // line 30
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 30, $this->source); })()), "id", [], "any", false, false, false, 30), "html", null, true);
        yield "</td>
                                </tr>
                                <tr>
                                    <th>Invoice Number:</th>
                                    <td>";
        // line 34
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 34, $this->source); })()), "invoiceNumber", [], "any", false, false, false, 34), "html", null, true);
        yield "</td>
                                </tr>
                                <tr>
                                    <th>Invoice Date:</th>
                                    <td>";
        // line 38
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 38, $this->source); })()), "invoiceDate", [], "any", false, false, false, 38), "F j, Y"), "html", null, true);
        yield "</td>
                                </tr>
                                <tr>
                                    <th>Customer ID:</th>
                                    <td>";
        // line 42
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 42, $this->source); })()), "customerId", [], "any", false, false, false, 42), "html", null, true);
        yield "</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class=\"col-md-6\">
                    <div class=\"card mb-4\">
                        <div class=\"card-header\">
                            <h5 class=\"mb-0\">Summary</h5>
                        </div>
                        <div class=\"card-body\">
                            <table class=\"table table-borderless\">
                                <tr>
                                    <th>Total Lines:</th>
                                    <td>";
        // line 58
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 58, $this->source); })()), "invoiceLines", [], "any", false, false, false, 58)), "html", null, true);
        yield "</td>
                                </tr>
                                <tr>
                                    <th>Total Amount:</th>
                                    <td>
                                        ";
        // line 63
        $context["totalAmount"] = 0;
        // line 64
        yield "                                        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 64, $this->source); })()), "invoiceLines", [], "any", false, false, false, 64));
        foreach ($context['_seq'] as $context["_key"] => $context["line"]) {
            // line 65
            yield "                                            ";
            $context["totalAmount"] = ((isset($context["totalAmount"]) || array_key_exists("totalAmount", $context) ? $context["totalAmount"] : (function () { throw new RuntimeError('Variable "totalAmount" does not exist.', 65, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, $context["line"], "amount", [], "any", false, false, false, 65));
            // line 66
            yield "                                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['line'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 67
        yield "                                        \$";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["totalAmount"]) || array_key_exists("totalAmount", $context) ? $context["totalAmount"] : (function () { throw new RuntimeError('Variable "totalAmount" does not exist.', 67, $this->source); })()), 2, ".", ","), "html", null, true);
        yield "
                                    </td>
                                </tr>
                                <tr>
                                    <th>Total VAT:</th>
                                    <td>
                                        ";
        // line 73
        $context["totalVat"] = 0;
        // line 74
        yield "                                        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 74, $this->source); })()), "invoiceLines", [], "any", false, false, false, 74));
        foreach ($context['_seq'] as $context["_key"] => $context["line"]) {
            // line 75
            yield "                                            ";
            $context["totalVat"] = ((isset($context["totalVat"]) || array_key_exists("totalVat", $context) ? $context["totalVat"] : (function () { throw new RuntimeError('Variable "totalVat" does not exist.', 75, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, $context["line"], "vatAmount", [], "any", false, false, false, 75));
            // line 76
            yield "                                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['line'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 77
        yield "                                        \$";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["totalVat"]) || array_key_exists("totalVat", $context) ? $context["totalVat"] : (function () { throw new RuntimeError('Variable "totalVat" does not exist.', 77, $this->source); })()), 2, ".", ","), "html", null, true);
        yield "
                                    </td>
                                </tr>
                                <tr>
                                    <th>Grand Total:</th>
                                    <td>
                                        ";
        // line 83
        $context["grandTotal"] = 0;
        // line 84
        yield "                                        ";
        $context['_parent'] = $context;
        $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 84, $this->source); })()), "invoiceLines", [], "any", false, false, false, 84));
        foreach ($context['_seq'] as $context["_key"] => $context["line"]) {
            // line 85
            yield "                                            ";
            $context["grandTotal"] = ((isset($context["grandTotal"]) || array_key_exists("grandTotal", $context) ? $context["grandTotal"] : (function () { throw new RuntimeError('Variable "grandTotal" does not exist.', 85, $this->source); })()) + CoreExtension::getAttribute($this->env, $this->source, $context["line"], "totalWithVat", [], "any", false, false, false, 85));
            // line 86
            yield "                                        ";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_key'], $context['line'], $context['_parent']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 87
        yield "                                        <strong>\$";
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber((isset($context["grandTotal"]) || array_key_exists("grandTotal", $context) ? $context["grandTotal"] : (function () { throw new RuntimeError('Variable "grandTotal" does not exist.', 87, $this->source); })()), 2, ".", ","), "html", null, true);
        yield "</strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            ";
        // line 96
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 96, $this->source); })()), "invoiceLines", [], "any", false, false, false, 96)) > 0)) {
            // line 97
            yield "                <div class=\"card\">
                    <div class=\"card-header\">
                        <h5 class=\"mb-0\">Invoice Lines</h5>
                    </div>
                    <div class=\"card-body\">
                        <div class=\"table-responsive\">
                            <table class=\"table table-striped\">
                                <thead class=\"table-dark\">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                        <th>Amount</th>
                                        <th>VAT Amount</th>
                                        <th>Total with VAT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ";
            // line 115
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable(CoreExtension::getAttribute($this->env, $this->source, (isset($context["invoice"]) || array_key_exists("invoice", $context) ? $context["invoice"] : (function () { throw new RuntimeError('Variable "invoice" does not exist.', 115, $this->source); })()), "invoiceLines", [], "any", false, false, false, 115));
            $context['loop'] = [
              'parent' => $context['_parent'],
              'index0' => 0,
              'index'  => 1,
              'first'  => true,
            ];
            if (is_array($context['_seq']) || (is_object($context['_seq']) && $context['_seq'] instanceof \Countable)) {
                $length = count($context['_seq']);
                $context['loop']['revindex0'] = $length - 1;
                $context['loop']['revindex'] = $length;
                $context['loop']['length'] = $length;
                $context['loop']['last'] = 1 === $length;
            }
            foreach ($context['_seq'] as $context["_key"] => $context["line"]) {
                // line 116
                yield "                                        <tr>
                                            <td>";
                // line 117
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["loop"], "index", [], "any", false, false, false, 117), "html", null, true);
                yield "</td>
                                            <td>";
                // line 118
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["line"], "description", [], "any", false, false, false, 118), "html", null, true);
                yield "</td>
                                            <td>";
                // line 119
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["line"], "quantity", [], "any", false, false, false, 119), "html", null, true);
                yield "</td>
                                            <td>\$";
                // line 120
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["line"], "amount", [], "any", false, false, false, 120), 2, ".", ","), "html", null, true);
                yield "</td>
                                            <td>\$";
                // line 121
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["line"], "vatAmount", [], "any", false, false, false, 121), 2, ".", ","), "html", null, true);
                yield "</td>
                                            <td><strong>\$";
                // line 122
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatNumber(CoreExtension::getAttribute($this->env, $this->source, $context["line"], "totalWithVat", [], "any", false, false, false, 122), 2, ".", ","), "html", null, true);
                yield "</strong></td>
                                        </tr>
                                    ";
                ++$context['loop']['index0'];
                ++$context['loop']['index'];
                $context['loop']['first'] = false;
                if (isset($context['loop']['revindex0'], $context['loop']['revindex'])) {
                    --$context['loop']['revindex0'];
                    --$context['loop']['revindex'];
                    $context['loop']['last'] = 0 === $context['loop']['revindex0'];
                }
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['line'], $context['_parent'], $context['loop']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 125
            yield "                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            ";
        } else {
            // line 131
            yield "                <div class=\"card\">
                    <div class=\"card-body text-center\">
                        <h5 class=\"card-title text-muted\">No Invoice Lines</h5>
                        <p class=\"card-text\">This invoice has no lines associated with it.</p>
                    </div>
                </div>
            ";
        }
        // line 138
        yield "        </div>
    </div>
";
        
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->leave($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof);

        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "invoice/show.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  347 => 138,  338 => 131,  330 => 125,  313 => 122,  309 => 121,  305 => 120,  301 => 119,  297 => 118,  293 => 117,  290 => 116,  273 => 115,  253 => 97,  251 => 96,  238 => 87,  232 => 86,  229 => 85,  224 => 84,  222 => 83,  212 => 77,  206 => 76,  203 => 75,  198 => 74,  196 => 73,  186 => 67,  180 => 66,  177 => 65,  172 => 64,  170 => 63,  162 => 58,  143 => 42,  136 => 38,  129 => 34,  122 => 30,  103 => 14,  97 => 11,  92 => 9,  87 => 6,  77 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Invoice #{{ invoice.invoiceNumber }} - Invoice Management System{% endblock %}

{% block body %}
    <div class=\"row\">
        <div class=\"col-12\">
            <div class=\"d-flex justify-content-between align-items-center mb-4\">
                <h1>Invoice #{{ invoice.invoiceNumber }}</h1>
                <div>
                    <a href=\"{{ path('app_invoice_index') }}\" class=\"btn btn-secondary\">
                        <i class=\"bi bi-arrow-left\"></i> Back to List
                    </a>
                    <a href=\"{{ path('app_invoice_new') }}\" class=\"btn btn-primary\">
                        <i class=\"bi bi-plus-circle\"></i> New Invoice
                    </a>
                </div>
            </div>

            <div class=\"row\">
                <div class=\"col-md-6\">
                    <div class=\"card mb-4\">
                        <div class=\"card-header\">
                            <h5 class=\"mb-0\">Invoice Details</h5>
                        </div>
                        <div class=\"card-body\">
                            <table class=\"table table-borderless\">
                                <tr>
                                    <th>Invoice ID:</th>
                                    <td>{{ invoice.id }}</td>
                                </tr>
                                <tr>
                                    <th>Invoice Number:</th>
                                    <td>{{ invoice.invoiceNumber }}</td>
                                </tr>
                                <tr>
                                    <th>Invoice Date:</th>
                                    <td>{{ invoice.invoiceDate|date('F j, Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Customer ID:</th>
                                    <td>{{ invoice.customerId }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class=\"col-md-6\">
                    <div class=\"card mb-4\">
                        <div class=\"card-header\">
                            <h5 class=\"mb-0\">Summary</h5>
                        </div>
                        <div class=\"card-body\">
                            <table class=\"table table-borderless\">
                                <tr>
                                    <th>Total Lines:</th>
                                    <td>{{ invoice.invoiceLines|length }}</td>
                                </tr>
                                <tr>
                                    <th>Total Amount:</th>
                                    <td>
                                        {% set totalAmount = 0 %}
                                        {% for line in invoice.invoiceLines %}
                                            {% set totalAmount = totalAmount + line.amount %}
                                        {% endfor %}
                                        \${{ totalAmount|number_format(2, '.', ',') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Total VAT:</th>
                                    <td>
                                        {% set totalVat = 0 %}
                                        {% for line in invoice.invoiceLines %}
                                            {% set totalVat = totalVat + line.vatAmount %}
                                        {% endfor %}
                                        \${{ totalVat|number_format(2, '.', ',') }}
                                    </td>
                                </tr>
                                <tr>
                                    <th>Grand Total:</th>
                                    <td>
                                        {% set grandTotal = 0 %}
                                        {% for line in invoice.invoiceLines %}
                                            {% set grandTotal = grandTotal + line.totalWithVat %}
                                        {% endfor %}
                                        <strong>\${{ grandTotal|number_format(2, '.', ',') }}</strong>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {% if invoice.invoiceLines|length > 0 %}
                <div class=\"card\">
                    <div class=\"card-header\">
                        <h5 class=\"mb-0\">Invoice Lines</h5>
                    </div>
                    <div class=\"card-body\">
                        <div class=\"table-responsive\">
                            <table class=\"table table-striped\">
                                <thead class=\"table-dark\">
                                    <tr>
                                        <th>#</th>
                                        <th>Description</th>
                                        <th>Quantity</th>
                                        <th>Amount</th>
                                        <th>VAT Amount</th>
                                        <th>Total with VAT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {% for line in invoice.invoiceLines %}
                                        <tr>
                                            <td>{{ loop.index }}</td>
                                            <td>{{ line.description }}</td>
                                            <td>{{ line.quantity }}</td>
                                            <td>\${{ line.amount|number_format(2, '.', ',') }}</td>
                                            <td>\${{ line.vatAmount|number_format(2, '.', ',') }}</td>
                                            <td><strong>\${{ line.totalWithVat|number_format(2, '.', ',') }}</strong></td>
                                        </tr>
                                    {% endfor %}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            {% else %}
                <div class=\"card\">
                    <div class=\"card-body text-center\">
                        <h5 class=\"card-title text-muted\">No Invoice Lines</h5>
                        <p class=\"card-text\">This invoice has no lines associated with it.</p>
                    </div>
                </div>
            {% endif %}
        </div>
    </div>
{% endblock %}
", "invoice/show.html.twig", "/Users/ntwaliandrew/Documents/php/kritek-conding-test/templates/invoice/show.html.twig");
    }
}
