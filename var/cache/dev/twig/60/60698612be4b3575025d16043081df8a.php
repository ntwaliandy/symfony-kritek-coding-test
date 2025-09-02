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

/* invoice/index.html.twig */
class __TwigTemplate_7bfbac9a470b51b14f6bc0c2e42e69a8 extends Template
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
        $__internal_6f47bbe9983af81f1e7450e9a3e3768f->enter($__internal_6f47bbe9983af81f1e7450e9a3e3768f_prof = new \Twig\Profiler\Profile($this->getTemplateName(), "template", "invoice/index.html.twig"));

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

        yield "Invoices - Invoice Management System";
        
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
                <h1>Invoices</h1>
                <a href=\"";
        // line 10
        yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_new");
        yield "\" class=\"btn btn-primary\">
                    <i class=\"bi bi-plus-circle\"></i> Create New Invoice
                </a>
            </div>

            ";
        // line 15
        if ((Twig\Extension\CoreExtension::length($this->env->getCharset(), (isset($context["invoices"]) || array_key_exists("invoices", $context) ? $context["invoices"] : (function () { throw new RuntimeError('Variable "invoices" does not exist.', 15, $this->source); })())) > 0)) {
            // line 16
            yield "                <div class=\"card\">
                    <div class=\"card-body\">
                        <div class=\"table-responsive\">
                            <table class=\"table table-striped table-hover\">
                                <thead class=\"table-dark\">
                                    <tr>
                                        <th>ID</th>
                                        <th>Invoice Number</th>
                                        <th>Date</th>
                                        <th>Customer ID</th>
                                        <th>Lines</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ";
            // line 31
            $context['_parent'] = $context;
            $context['_seq'] = CoreExtension::ensureTraversable((isset($context["invoices"]) || array_key_exists("invoices", $context) ? $context["invoices"] : (function () { throw new RuntimeError('Variable "invoices" does not exist.', 31, $this->source); })()));
            foreach ($context['_seq'] as $context["_key"] => $context["invoice"]) {
                // line 32
                yield "                                        <tr>
                                            <td>";
                // line 33
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "id", [], "any", false, false, false, 33), "html", null, true);
                yield "</td>
                                            <td>";
                // line 34
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "invoiceNumber", [], "any", false, false, false, 34), "html", null, true);
                yield "</td>
                                            <td>";
                // line 35
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Twig\Extension\CoreExtension']->formatDate(CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "invoiceDate", [], "any", false, false, false, 35), "Y-m-d"), "html", null, true);
                yield "</td>
                                            <td>";
                // line 36
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "customerId", [], "any", false, false, false, 36), "html", null, true);
                yield "</td>
                                            <td>";
                // line 37
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(Twig\Extension\CoreExtension::length($this->env->getCharset(), CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "invoiceLines", [], "any", false, false, false, 37)), "html", null, true);
                yield "</td>
                                            <td>
                                                <a href=\"";
                // line 39
                yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape($this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_show", ["id" => CoreExtension::getAttribute($this->env, $this->source, $context["invoice"], "id", [], "any", false, false, false, 39)]), "html", null, true);
                yield "\" 
                                                   class=\"btn btn-sm btn-outline-primary\">
                                                    View
                                                </a>
                                            </td>
                                        </tr>
                                    ";
            }
            $_parent = $context['_parent'];
            unset($context['_seq'], $context['_key'], $context['invoice'], $context['_parent']);
            $context = array_intersect_key($context, $_parent) + $_parent;
            // line 46
            yield "                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            ";
        } else {
            // line 52
            yield "                <div class=\"card\">
                    <div class=\"card-body text-center\">
                        <h5 class=\"card-title text-muted\">No Invoices Found</h5>
                        <p class=\"card-text\">Start by creating your first invoice.</p>
                        <a href=\"";
            // line 56
            yield $this->extensions['Symfony\Bridge\Twig\Extension\RoutingExtension']->getPath("app_invoice_new");
            yield "\" class=\"btn btn-primary\">
                            Create First Invoice
                        </a>
                    </div>
                </div>
            ";
        }
        // line 62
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
        return "invoice/index.html.twig";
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
        return array (  182 => 62,  173 => 56,  167 => 52,  159 => 46,  146 => 39,  141 => 37,  137 => 36,  133 => 35,  129 => 34,  125 => 33,  122 => 32,  118 => 31,  101 => 16,  99 => 15,  91 => 10,  85 => 6,  75 => 5,  58 => 3,  41 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("{% extends 'base.html.twig' %}

{% block title %}Invoices - Invoice Management System{% endblock %}

{% block body %}
    <div class=\"row\">
        <div class=\"col-12\">
            <div class=\"d-flex justify-content-between align-items-center mb-4\">
                <h1>Invoices</h1>
                <a href=\"{{ path('app_invoice_new') }}\" class=\"btn btn-primary\">
                    <i class=\"bi bi-plus-circle\"></i> Create New Invoice
                </a>
            </div>

            {% if invoices|length > 0 %}
                <div class=\"card\">
                    <div class=\"card-body\">
                        <div class=\"table-responsive\">
                            <table class=\"table table-striped table-hover\">
                                <thead class=\"table-dark\">
                                    <tr>
                                        <th>ID</th>
                                        <th>Invoice Number</th>
                                        <th>Date</th>
                                        <th>Customer ID</th>
                                        <th>Lines</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {% for invoice in invoices %}
                                        <tr>
                                            <td>{{ invoice.id }}</td>
                                            <td>{{ invoice.invoiceNumber }}</td>
                                            <td>{{ invoice.invoiceDate|date('Y-m-d') }}</td>
                                            <td>{{ invoice.customerId }}</td>
                                            <td>{{ invoice.invoiceLines|length }}</td>
                                            <td>
                                                <a href=\"{{ path('app_invoice_show', {'id': invoice.id}) }}\" 
                                                   class=\"btn btn-sm btn-outline-primary\">
                                                    View
                                                </a>
                                            </td>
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
                        <h5 class=\"card-title text-muted\">No Invoices Found</h5>
                        <p class=\"card-text\">Start by creating your first invoice.</p>
                        <a href=\"{{ path('app_invoice_new') }}\" class=\"btn btn-primary\">
                            Create First Invoice
                        </a>
                    </div>
                </div>
            {% endif %}
        </div>
    </div>
{% endblock %}
", "invoice/index.html.twig", "/Users/ntwaliandrew/Documents/php/kritek-conding-test/templates/invoice/index.html.twig");
    }
}
